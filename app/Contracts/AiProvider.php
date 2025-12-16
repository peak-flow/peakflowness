<?php

namespace App\Contracts;

interface AiProvider
{
    /**
     * Send a chat message and get a response.
     */
    public function chat(string $systemPrompt, string $userMessage): string;

    /**
     * Get the provider name.
     */
    public function name(): string;
}
