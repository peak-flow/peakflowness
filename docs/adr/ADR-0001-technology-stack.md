# ADR-0001: Technology Stack Selection

## Status
Accepted

## Date
2025-12-16

## Context
PeakFlowness is a productivity application that needs to:
- Manage projects and tasks with CRUD operations
- Integrate with AI services for task breakdown and priority coaching
- Provide a responsive, interactive UI
- Support future features like semantic search

We needed to choose technologies that balance simplicity, performance, and future
extensibility.

## Decision

### Backend: Laravel 12 with PHP 8.4
Laravel provides a mature, well-documented framework with excellent ORM, routing,
and service container. PHP 8.4 offers modern language features.

### Frontend Strategy: Minimal Livewire + Alpine.js
- **Livewire**: Reserved for truly dynamic features (AI streaming responses)
- **Alpine.js (CDN)**: Primary interactivity tool for toggles, modals, dropdowns
- **Tailwind CSS (CDN)**: Utility-first styling

This hybrid approach avoids the overhead of a full SPA while providing
interactivity where needed.

### Database: PostgreSQL
Chosen over SQLite for:
- Future pgvector extension for semantic search
- Better concurrent write handling
- Production-ready from the start

### Dev Tools
- Laravel Telescope: Request/query/exception monitoring at `/telescope`
- Laravel Debugbar: In-page debugging panel

## Rationale

### Why not full Livewire everywhere?
Livewire adds overhead for simple interactions. A delete confirmation modal
doesn't need server roundtrips. Alpine.js handles these cases with ~15KB of
JavaScript.

### Why not a JavaScript SPA (React/Vue)?
The app is primarily CRUD with occasional AI interactions. A full SPA would
add build complexity, API versioning concerns, and slower initial page loads
without significant benefit.

### Why PostgreSQL over SQLite?
SQLite is excellent for single-user apps, but we anticipate:
- Semantic search via pgvector
- Potential multi-user support
- Background job processing with concurrent writes

Starting with PostgreSQL avoids a future migration.

### Why CDN for Tailwind/Alpine?
Development speed. No build step required. For production, these can be
bundled via Vite if performance becomes a concern.

## Consequences
- Simple deployment (PHP + PostgreSQL)
- Fast development cycle (no JS build step)
- Clear separation: server renders HTML, Alpine enhances it
- Livewire reserved for features that genuinely need it (AI streaming)
- PostgreSQL requires local/Docker setup vs SQLite's zero-config
