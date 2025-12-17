# ADR-0004: Task-Project Data Model

## Status
Accepted

## Date
2025-12-16

## Context
We needed to define how tasks relate to projects. Two options were considered:
1. Many-to-many: Tasks can belong to multiple projects
2. Belongs-to: Each task belongs to exactly one project

Additionally, tasks need to support subtasks for AI-generated task breakdowns.

## Decision

### Tasks Belong To Projects (Not Many-to-Many)
```php
// Task model
public function project(): BelongsTo
{
    return $this->belongsTo(Project::class);
}
```

### Self-Referential Parent-Child for Subtasks
```php
// Task model
public function parent(): BelongsTo
{
    return $this->belongsTo(Task::class, 'parent_id');
}

public function children(): HasMany
{
    return $this->hasMany(Task::class, 'parent_id')->orderBy('position');
}
```

### Schema
```
tasks
- id
- project_id (required FK)
- inbox_item_id (nullable FK, traceability)
- parent_id (nullable FK to tasks, for subtasks)
- title
- description (nullable)
- priority (low, medium, high, urgent)
- status (pending, in_progress, done)
- position (for ordering)
- timestamps
```

### Project Helper Methods
```php
// Project model
public function tasks(): HasMany
{
    return $this->hasMany(Task::class);
}

public function rootTasks(): HasMany
{
    return $this->hasMany(Task::class)
        ->whereNull('parent_id')
        ->orderBy('position');
}
```

## Rationale

### Why not many-to-many?
Initial instinct was many-to-many for flexibility. However:

1. **Complexity without benefit**: In practice, tasks rarely need to belong
   to multiple projects. When they do, it often indicates the task should
   be split.

2. **Clearer ownership**: belongsTo makes it obvious where a task lives.
   No ambiguity about which project's board shows it.

3. **Simpler queries**: No pivot table, no sync() calls, no orphan concerns.

4. **Future tagging**: If loose associations are needed, a polymorphic
   tagging system is more appropriate than overloading the project relationship.

### Why self-referential subtasks?
The AI task breakdown feature generates mini-tasks from a parent task.
Self-referential relationship:
- Keeps all tasks in one table
- Allows arbitrary nesting depth
- Simple recursive queries
- Matches mental model of "task with checklist"

### Why position column?
Tasks need ordering within their context:
- Root tasks ordered within project
- Subtasks ordered within parent
- Enables future drag-and-drop reordering

## Alternatives Considered

### Many-to-Many Tasks ↔ Projects
Rejected. Added complexity for a use case that rarely occurs. If a task
genuinely spans projects, the user can create linked tasks or use tags.

### Separate Subtask Model
Rejected. Would require two models for essentially the same entity.
Self-referential is cleaner and more flexible.

### No Position Column
Rejected. Ordering is fundamental to task management. Adding later would
require migration and UI updates.

## Consequences
- Each task has exactly one project (clear ownership)
- Tasks can have unlimited subtask depth via parent_id
- Project.rootTasks provides top-level tasks for display
- AI-generated subtasks link to parent via parent_id
- Future tag system can provide loose cross-project associations
