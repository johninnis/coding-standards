# 19. A failure is never read as a condition

## Status

Accepted

## Context

A verifier returning `?SomeFailure` means null is success, the reverse of what a condition reads as. An enum case or object is truthy, so `if ($verifier->verify($input))` compiles, passes the analyser at its strictest level, and accepts exactly the inputs that failed. It is a security bypass that looks like correct code.

The alternatives were to have verifiers return a dedicated success value, which makes every call site heavier to protect against one misuse, or to enable a general ban on non-boolean conditions, which rejects ordinary idiom across a whole codebase to reach this one case.

## Decision

Any expression whose type may be a class named `*Failure` is an error wherever it is read as a condition: `if`, `elseif`, `while`, `do`, a ternary's condition, `!`, and the operands of the boolean operators. It is compared with `null` or `instanceof`. There is no fence.

## Consequences

- The null-means-success shape stays, and its one dangerous misreading is mechanically impossible.
- A failure type must keep the `*Failure` suffix, which the suffix rules already require, for this rule to see it.
- Do not add a fence: there is no sound reason to read a failure as a boolean.
