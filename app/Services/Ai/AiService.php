<?php

namespace App\Services\Ai;

use App\Contracts\AiProvider;
use App\Models\AiCompletion;

class AiService
{
    public function __construct(
        private AiProvider $provider
    ) {}

    /**
     * Break down a task into mini-tasks.
     */
    public function breakdownTask(string $taskDescription): array
    {
        $systemPrompt = <<<PROMPT
You are a task breakdown assistant. Given a task, break it down into smaller, actionable mini-tasks.

Rules:
- Return 3-7 mini-tasks
- Each mini-task should be specific and actionable
- Keep each mini-task concise (under 100 characters)
- Return ONLY a JSON array of strings, no other text

Example output:
["Set up database schema", "Create API endpoints", "Write unit tests"]
PROMPT;

        $userMessage = "Break down this task: {$taskDescription}";
        $response = $this->chat($systemPrompt, $userMessage, 'task-breakdown');

        // Parse JSON from response
        $json = $this->extractJson($response);

        return $json ?? [$taskDescription]; // Fallback to original if parsing fails
    }

    /**
     * Coach on task priority (urgent vs important).
     */
    public function priorityCoach(array $tasks, string $userClaim): string
    {
        $taskList = collect($tasks)->map(fn($t, $i) => ($i + 1) . ". {$t}")->join("\n");

        $systemPrompt = <<<PROMPT
You are a productivity coach who helps people distinguish between urgent and important tasks using the Eisenhower Matrix.

Your job is to:
1. Challenge assumptions about what's truly urgent vs important
2. Ask probing questions
3. Help reprioritize if needed
4. Be direct but supportive

Keep responses concise (under 200 words).
PROMPT;

        $userMessage = "Here are my current tasks:\n{$taskList}\n\nI think: {$userClaim}";

        return $this->chat($systemPrompt, $userMessage, 'priority-coach');
    }

    /**
     * Triage an inbox item against existing projects.
     */
    public function triageInboxItem(string $content, $projects): array
    {
        $projectList = $projects->map(function ($p) {
            $desc = $p->description ? " - {$p->description}" : '';
            return "- ID {$p->id}: {$p->name}{$desc}";
        })->join("\n");

        $systemPrompt = <<<PROMPT
You are a productivity assistant that helps organize thoughts and ideas into projects and tasks.

Given user input and a list of existing projects, analyze where this input belongs.

Return a JSON object with an "options" array containing 2-4 options for the user to choose from.
Each option should have:
- type: "new_project", "split_projects", or "task_for_project"
- reasoning: brief explanation why this option makes sense

For "new_project":
- title: suggested project name
- description: brief description

For "split_projects":
- projects: array of {title, description} objects

For "task_for_project":
- project_id: the ID of the existing project
- project_name: the name of the project
- task_title: suggested task title

Rules:
- Always include at least one "new_project" option
- Only suggest "task_for_project" if there's a clear match to an existing project
- Only suggest "split_projects" if the input clearly contains multiple distinct concerns
- Keep task titles concise (under 80 characters)
- Return ONLY valid JSON, no other text
PROMPT;

        $userMessage = "Input to triage:\n{$content}\n\nExisting active projects:\n{$projectList}";

        if ($projects->isEmpty()) {
            $userMessage = "Input to triage:\n{$content}\n\nNo existing projects yet.";
        }

        $response = $this->chat($systemPrompt, $userMessage, 'inbox-triage');

        $parsed = $this->extractJsonObject($response);

        // Fallback if parsing fails
        if (!$parsed || !isset($parsed['options'])) {
            return [
                'options' => [
                    [
                        'type' => 'new_project',
                        'title' => 'New Project',
                        'description' => $content,
                        'reasoning' => 'AI response could not be parsed. Creating as new project.',
                    ],
                ],
            ];
        }

        return $parsed;
    }

    /**
     * Send a chat and log the completion.
     */
    public function chat(string $systemPrompt, string $userMessage, ?string $purpose = null): string
    {
        $startTime = microtime(true);
        $error = null;
        $response = '';
        $success = true;

        try {
            $response = $this->provider->chat($systemPrompt, $userMessage);
        } catch (\Throwable $e) {
            $success = false;
            $error = $e->getMessage();
            throw $e;
        } finally {
            $durationMs = (int) ((microtime(true) - $startTime) * 1000);

            AiCompletion::create([
                'provider' => $this->provider->name(),
                'model' => config('ai.local.model'), // TODO: get from provider
                'purpose' => $purpose,
                'system_prompt' => $systemPrompt,
                'user_message' => $userMessage,
                'response' => $response,
                'duration_ms' => $durationMs,
                'success' => $success,
                'error' => $error,
            ]);
        }

        return $response;
    }

    /**
     * Get the current provider name.
     */
    public function providerName(): string
    {
        return $this->provider->name();
    }

    /**
     * Extract JSON array from a response that might contain other text.
     */
    private function extractJson(string $response): ?array
    {
        // Try direct decode first
        $decoded = json_decode($response, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Try to find JSON array in response
        if (preg_match('/\[.*\]/s', $response, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }

    /**
     * Extract JSON object from a response that might contain other text.
     */
    private function extractJsonObject(string $response): ?array
    {
        // Try direct decode first
        $decoded = json_decode($response, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Try to find JSON object in response
        if (preg_match('/\{.*\}/s', $response, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }
}
