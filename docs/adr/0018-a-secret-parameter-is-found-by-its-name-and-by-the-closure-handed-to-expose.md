# 18. A secret parameter is found by its name and by the closure handed to `expose()`

## Status

Accepted

## Context

An exception captures the arguments of every frame above its throw point unless `zend.exception_ignore_args` is on, which it is not by default. A secret passed as a `string` therefore reaches whatever logs the exception. `#[SensitiveParameter]` closes that, and a parameter without it is invisible in review.

Nothing in a type says a string is secret, so a rule has to infer it. The alternatives were marking every string parameter in crypto code, which buries the signal and cannot tell where crypto code ends, or a project-configured list of parameters, which is exactly the list that goes stale.

## Decision

- A `string` parameter whose name contains `privkey`, `privatekey`, `seckey`, `secret`, `password`, `passphrase` or `plaintext`, or is `prk` or starts `nsec`, must carry the attribute.
- A closure handed inline to a method named `expose` must carry it on its first parameter, whatever the parameter is called: the name of the method, not of the parameter, says the bytes are secret.
- There is no fence. The attribute costs nothing, so a parameter wrongly matched is marked rather than exempted.
- Test code is exempt: a fixture's secrets are not secrets.

## Consequences

- A secret under a name outside the vocabulary is missed. Accepted: a name a reader would not recognise as secret is its own defect, and the vocabulary grows when one is found.
- A callable that is not an inline closure, such as `self::check(...)`, is not looked through; the named method's own parameter must be marked by hand.
- Do not widen the rule to every string, and do not add a fence to it.
