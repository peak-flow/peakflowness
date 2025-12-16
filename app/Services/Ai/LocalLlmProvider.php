<?php

namespace App\Services\Ai;

use App\Contracts\AiProvider;
use Illuminate\Support\Facades\Http;

class LocalLlmProvider implements AiProvider
{
    public function __construct(
        private string $baseUrl,
        private string $model,
    ) {}

    public function chat(string $systemPrompt, string $userMessage): string
    {
        $response = Http::timeout(120)->post("{$this->baseUrl}/v1/chat/completions", [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userMessage],
            ],
        ]);

        if (!$response->successful()) {
            throw new \RuntimeException("AI request failed: " . $response->body());
        }

        return $response->json('choices.0.message.content', '');
    }

    public function name(): string
    {
        return 'local-llm';
    }
}
