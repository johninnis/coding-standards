# 20. A comment is a type annotation or a one-line fence

## Status

Accepted

## Context

Code that needs a comment to be understood is code whose names do not yet say what it does. A comment also has no compiler: it goes on describing what the code did when it was written, while the code moves on. Two kinds of comment carry what code cannot: a type PHP's syntax cannot express (`list<Event>`, `@template T`), which the analyser checks, and a one-line `// Deliberate: … — see ADR-NNNN` fence that stops a refactor from undoing a recorded decision, whose reasoning lives in the record.

Without a check, prose accumulates anyway: a class summary, a description after a `@param`, a two-line fence whose second line explains rather than points. Each is small, and every one reads as permission for the next.

The parse tree attaches a comment to the node after it and drops one with no node to attach to, so a rule that reads comments from nodes misses some.

## Decision

`innis.noProseComments` reads every comment token in a file, test code included.

- A docblock may hold only type tags: `@param`, `@return`, `@var`, `@throws`, `@template` and its variance forms, `@extends`, `@implements`, `@property` and its read and write forms, `@method`, `@mixin`, `@internal`, and any `@phpstan-` or `@psalm-` tag. A tag must carry no description, and the docblock no text outside its tags. `@see`, `@inheritDoc` and `@deprecated` are refused: a reference is a name in the code, `#[\Override]` replaces inheritance notes, and `#[\Deprecated]` replaces the deprecation note.
- Any other comment must be a fence: a single line carrying `Deliberate:` or an `ADR-NNNN` reference. A fence that runs onto a second line is refused there, because the reasoning belongs in the record it points to.
- A docblock is never a fence, however it mentions an ADR.
- The rule itself takes no fence. A genuinely complex algorithm whose intent naming cannot carry is explained in an ADR and pointed at with a fence.

## Consequences

- Every comment a reader meets is either checked by the analyser or points to a record that explains it.
- Reasoning that used to sit in a docblock moves to an ADR or into a name. Removing a docblock that held the only copy of a reason loses that reason, so each removal is read first.
- A file meant to contain comments, such as a fixture testing this rule, sits outside the analysed paths, as the rule fixtures already do.
