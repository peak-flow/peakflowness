# PeakFlowness - Architecture Decisions

## Overview
Productivity app for project/task management with AI-powered task breakdown and priority coaching.

## Tech Stack

| Layer | Choice | Reasoning |
|-------|--------|-----------|
| Framework | Laravel 11 | User preference, rapid development |
| Frontend | Alpine.js (primary) | Lightweight, minimal JS for most interactions |
| Dynamic UI | Livewire | Only for AI streaming responses |
| Database | PostgreSQL | Future semantic search with pgvector (single DB for text + vectors) |
| Styling | Tailwind CSS | Ships with Laravel, fast prototyping |
| AI Provider | Claude API (swappable) | Primary provider, abstracted for future local LLM support |

## Architecture Decisions

### ADR-001: PostgreSQL over SQLite
**Decision:** Use PostgreSQL from day 1
**Context:** Need fast MVP but also planning semantic search feature
**Options considered:**
1. SQLite (fastest setup)
2. SQLite + external vector DB (Pinecone)
3. PostgreSQL with pgvector

**Reasoning:**
- pgvector allows semantic search in same DB as application data
- Enables hybrid queries (text + vector) in single SQL statement
- JOINs between vectors and relational data are native
- Avoids multi-DB sync complexity
- Performance difference at MVP scale is negligible (~2ms vs ~5ms writes)

### ADR-002: Tasks belong_to Project (not many-to-many)
**Decision:** One task belongs to one project
**Context:** User initially wanted tasks shared across projects
**Reasoning:**
- 95% of tasks belong to single project
- Many-to-many adds: pivot table, complex UI, mental overhead
- For rare shared tasks: duplicate or use "Cross-project" project
- Can revisit in v2 if actual need emerges

### ADR-003: Two Separate AI Agents (not combined)
**Decision:** Separate agents for task breakdown and priority coaching
**Context:** Considered combining into single "smart" agent
**Reasoning:**
- Unix philosophy: do one thing well
- Same code pattern, different prompts
- Clearer UX: user knows what they're asking for
- Easier to tune prompts independently
- Overhead is minimal (~30 min extra dev time)

### ADR-004: AI Provider Abstraction (planned for v0.0.2)
**Decision:** Hardcode Claude for MVP, but isolate in single service class
**Context:** User wants local LLM option for "sensitive" projects
**Implementation plan:**
```php
interface AiProvider {
    public function chat(string $systemPrompt, string $userMessage): string;
}
// MVP: ClaudeProvider only
// v0.0.2: Add LocalLlmProvider, per-project config
```
**Reasoning:**
- Don't over-engineer MVP
- Single service class = single file to modify for swap
- Future: project-level AI provider setting

### ADR-005: Livewire Only for AI Responses
**Decision:** Alpine.js for all CRUD, Livewire only for AI streaming
**Context:** User wants minimal Livewire usage
**Reasoning:**
- Alpine.js is lighter for simple interactions
- Livewire shines for real-time updates (AI streaming)
- Reduces cognitive overhead of mixing patterns
- Better performance for simple forms

## Database Schema

### projects
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| name | string | |
| description | text | nullable |
| status | enum | active, archived, completed |
| created_at | timestamp | |
| updated_at | timestamp | |

### tasks
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| project_id | bigint | FK to projects |
| parent_id | bigint | FK to tasks (nullable, self-reference for mini-tasks) |
| title | string | |
| description | text | nullable |
| priority | enum | low, medium, high, urgent |
| status | enum | pending, in_progress, done |
| position | integer | ordering within parent/project |
| created_at | timestamp | |
| updated_at | timestamp | |

### brain_dumps
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| project_id | bigint | FK to projects (use "Ether" project for orphans) |
| title | string | |
| content | text | markdown supported |
| url | string | nullable, for link-type dumps |
| created_at | timestamp | |
| updated_at | timestamp | |

### tags
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| name | string | |
| slug | string | unique |
| color | string | nullable, hex color for future UI |
| created_at | timestamp | |
| updated_at | timestamp | |

### taggables (polymorphic pivot)
| Column | Type | Notes |
|--------|------|-------|
| tag_id | bigint | FK to tags |
| taggable_id | bigint | |
| taggable_type | string | App\Models\Task, Project, BrainDump |

## Feature Scope (MVP v0.1.0)

| Feature | Status | Livewire? |
|---------|--------|-----------|
| Projects CRUD | Planned | No |
| Tasks CRUD (with children) | Planned | No |
| Task Breakdown Agent | Planned | Yes |
| Priority Coach Agent | Planned | Yes |
| Brain Dump | Planned | No |
| Tags (basic) | Planned | No |

## Future Considerations (v0.0.2+)
- [ ] Semantic search with pgvector
- [ ] AI provider per-project setting
- [ ] Local LLM integration (LM Studio endpoint)
- [ ] Task templates from brain dumps
- [ ] Tag colors in UI
