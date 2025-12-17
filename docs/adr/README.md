# Architecture Decision Records

This directory contains Architecture Decision Records (ADRs) for the PeakFlowness
project. ADRs document significant technical decisions, their context, and
consequences.

## Index

| ADR | Title | Status |
|-----|-------|--------|
| [ADR-0001](ADR-0001-technology-stack.md) | Technology Stack Selection | Accepted |
| [ADR-0002](ADR-0002-inbox-item-model.md) | InboxItem as Unified Capture Model | Accepted |
| [ADR-0003](ADR-0003-ai-provider-architecture.md) | AI Provider Architecture | Accepted |
| [ADR-0004](ADR-0004-task-project-data-model.md) | Task-Project Data Model | Accepted |
| [ADR-0005](ADR-0005-ui-ux-principles.md) | UI/UX Implementation Principles | Accepted |
| [ADR-0006](ADR-0006-ai-fallback-system.md) | AI Fallback System | Proposed |

## ADR Status Definitions

- **Proposed**: Under discussion, not yet implemented
- **Accepted**: Decision made and implemented
- **Deprecated**: Superseded by a newer decision
- **Rejected**: Considered but not adopted

## Creating New ADRs

Use the template:

```markdown
# ADR-XXXX: Title

## Status
Proposed | Accepted | Deprecated | Rejected

## Date
YYYY-MM-DD

## Context
What is the issue we're addressing?

## Decision
What did we decide?

## Rationale
Why did we choose this approach?

## Alternatives Considered
What else did we consider?

## Consequences
What are the implications of this decision?
```
