<?php

namespace App\Http\Controllers;

use App\Models\InboxItem;
use App\Models\Project;
use App\Models\Task;
use App\Services\Ai\AiService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;

class InboxItemController extends Controller
{
    public function __construct(
        private AiService $aiService,
    ) {}

    public function index()
    {
        $inboxItems = InboxItem::where('status', 'pending')
            ->latest()
            ->get();

        return view('inbox.index', compact('inboxItems'));
    }

    public function create()
    {
        return view('inbox.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $inboxItem = InboxItem::create($validated);

        return redirect()->route('inbox.triage', $inboxItem);
    }

    public function triage(InboxItem $inboxItem)
    {
        $aiError = null;

        if ($inboxItem->ai_suggestion === null) {
            $projects = Project::where('status', 'active')
                ->select('id', 'name', 'description')
                ->get();

            try {
                $suggestion = $this->aiService->triageInboxItem($inboxItem->content, $projects);
                $inboxItem->update(['ai_suggestion' => $suggestion]);
            } catch (ConnectionException $e) {
                $aiError = $this->buildConnectionError();
            } catch (\RuntimeException $e) {
                $aiError = 'AI service error: ' . $e->getMessage();
            }
        }

        return view('inbox.triage', compact('inboxItem', 'aiError'));
    }

    public function retriage(Request $request, InboxItem $inboxItem)
    {
        $validated = $request->validate([
            'clarification' => ['required', 'string'],
        ]);

        $projects = Project::where('status', 'active')
            ->select('id', 'name', 'description')
            ->get();

        $contentWithClarification = $inboxItem->content . "\n\nUser clarification: " . $validated['clarification'];

        try {
            $suggestion = $this->aiService->triageInboxItem($contentWithClarification, $projects);
            $inboxItem->update(['ai_suggestion' => $suggestion]);
        } catch (ConnectionException $e) {
            return redirect()->route('inbox.triage', $inboxItem)
                ->with('error', $this->buildConnectionError());
        } catch (\RuntimeException $e) {
            return redirect()->route('inbox.triage', $inboxItem)
                ->with('error', 'AI service error: ' . $e->getMessage());
        }

        return redirect()->route('inbox.triage', $inboxItem);
    }

    public function process(Request $request, InboxItem $inboxItem)
    {
        $validated = $request->validate([
            'action' => ['required', 'string'],
            'option_index' => ['required', 'integer'],
        ]);

        $options = $inboxItem->ai_suggestion['options'] ?? [];
        $selectedOption = $options[$validated['option_index']] ?? null;

        if (!$selectedOption) {
            return back()->with('error', 'Invalid option selected.');
        }

        match ($selectedOption['type']) {
            'new_project' => $this->createNewProject($inboxItem, $selectedOption),
            'split_projects' => $this->createSplitProjects($inboxItem, $selectedOption),
            'task_for_project' => $this->createTaskForProject($inboxItem, $selectedOption),
            default => null,
        };

        $inboxItem->markProcessed();

        return redirect()->route('inbox.index')->with('success', 'Inbox item processed.');
    }

    public function archive(InboxItem $inboxItem)
    {
        $inboxItem->archive();

        return redirect()->route('inbox.index')->with('success', 'Inbox item archived.');
    }

    private function createNewProject(InboxItem $inboxItem, array $option): void
    {
        Project::create([
            'inbox_item_id' => $inboxItem->id,
            'name' => $option['title'],
            'description' => $option['description'] ?? $inboxItem->content,
            'status' => 'active',
        ]);
    }

    private function createSplitProjects(InboxItem $inboxItem, array $option): void
    {
        foreach ($option['projects'] as $projectData) {
            Project::create([
                'inbox_item_id' => $inboxItem->id,
                'name' => $projectData['title'],
                'description' => $projectData['description'] ?? null,
                'status' => 'active',
            ]);
        }
    }

    private function createTaskForProject(InboxItem $inboxItem, array $option): void
    {
        Task::create([
            'inbox_item_id' => $inboxItem->id,
            'project_id' => $option['project_id'],
            'title' => $option['task_title'],
            'description' => $inboxItem->content,
            'priority' => 'medium',
            'status' => 'pending',
        ]);
    }

    private function buildConnectionError(): string
    {
        $provider = config('ai.provider');
        $url = config("ai.{$provider}.url", 'unknown');
        $model = config("ai.{$provider}.model", 'unknown');

        return "Could not connect to AI server ({$url}, model: {$model})";
    }
}
