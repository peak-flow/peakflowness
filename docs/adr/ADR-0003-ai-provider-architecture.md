# ADR-0003: AI Provider Architecture

## Status
Accepted

## Date
2025-12-17

## Context
The application uses AI for multiple purposes:
1. **Task Breakdown**: Decompose tasks into actionable mini-tasks
2. **Priority Coaching**: Challenge assumptions using Eisenhower Matrix
3. **Inbox Triage**: Suggest where brain dumps should be routed

We need to:
- Support multiple AI providers (local LLM via LM Studio, Claude API)
- Swap providers without code changes (config-driven)
- Log all AI interactions for prompt optimization
- Handle provider failures gracefully
- Eventually support fallback chains

## Decision

### Interface-Based Provider Abstraction
```php
// app/Contracts/AiProvider.php
interface AiProvider
{
    public function chat(string $systemPrompt, string $userMessage): string;
    public function name(): string;
}
```

Implementations:
- `LocalLlmProvider`: LM Studio / OpenAI-compatible endpoints
- `ClaudeProvider`: Anthropic Claude API (future)

### Centralized AiService
```php
// app/Services/Ai/AiService.php
class AiService
{
    public function breakdownTask(string $taskDescription): array;
    public function priorityCoach(array $tasks, string $userClaim): string;
    public function triageInboxItem(string $content, $projects): array;
}
```

The service:
- Wraps all provider calls
- Logs every interaction to `AiCompletion` model
- Handles response parsing (JSON extraction)
- Provides domain-specific methods

### AI Completion Logging
Every AI call is logged with:
- provider, model, purpose
- system_prompt, user_message, response
- duration_ms, success, error
- timestamps

This enables:
- Prompt optimization over time
- Cost tracking
- Debugging failed requests
- A/B testing prompts

### Configuration
```php
// config/ai.php
'provider' => env('AI_PROVIDER', 'local'),
'local' => [
    'url' => env('AI_LOCAL_URL', 'http://localhost:1234'),
    'model' => env('AI_LOCAL_MODEL', 'qwen/qwen3-vl-30b'),
],
'claude' => [
    'api_key' => env('CLAUDE_API_KEY'),
    'model' => env('CLAUDE_MODEL', 'claude-sonnet-4-20250514'),
],
```

### Dependency Injection
```php
// AppServiceProvider
$this->app->singleton(AiProvider::class, function ($app) {
    return match (config('ai.provider')) {
        'local' => new LocalLlmProvider(...),
        'claude' => new ClaudeProvider(...),
    };
});
```

## Rationale

### Why separate AiProvider interface?
- Clean abstraction for testing (mock providers)
- Swap implementations via config
- Each provider handles its own API quirks

### Why a centralized AiService?
- Single place for logging logic
- Domain methods hide prompt engineering
- Consistent error handling
- Easier to add cross-cutting concerns (rate limiting, caching)

### Why log everything?
AI is probabilistic. Logging enables:
- Understanding what prompts work
- Debugging unexpected responses
- Measuring latency and costs
- Future fine-tuning data

### Why put interface in app/Contracts/?
Laravel convention. Contracts folder signals "this is an interface meant
for implementation swapping."

## Error Handling

### Current Implementation
- Catch `ConnectionException` at controller level
- Show provider-agnostic error with server/model info
- Provide Retry button
- Placeholder for fallback AI

### Future: Fallback Chain (Not Yet Implemented)
```php
// Planned config structure
'providers' => ['local', 'claude'],
'fallback_enabled' => true,
```

AiService would:
1. Try primary provider
2. On connection failure, try next in chain
3. Log which provider succeeded
4. UI shows "Used fallback: Claude" indicator

## Consequences
- All AI logic centralized in AiService
- Easy to add new providers (implement interface, add to config)
- Full audit trail of AI interactions
- Graceful degradation when providers are unavailable
- Foundation ready for fallback feature

## Files
- `app/Contracts/AiProvider.php` - Interface
- `app/Services/Ai/LocalLlmProvider.php` - LM Studio implementation
- `app/Services/Ai/AiService.php` - Central service with logging
- `app/Models/AiCompletion.php` - Log model
- `config/ai.php` - Provider configuration
