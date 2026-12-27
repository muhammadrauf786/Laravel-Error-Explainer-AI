# Laravel Error Explainer AI: Local Exception Diagnosis Sketch

A Laravel sketch that intercepts local exceptions, trims vendor stack frames, and asks a language model for a plain English explanation and suggested fix.

Write-up with honest limits: https://muhammadrauf.com/laravel-error-explainer-ai-plain-english-stack-trace/

## Honest scope first

This is a handler and service sketch, not an installable package. Do not use it on an application holding real data until redaction, narrow interception, reply validation, and the missing error view are built.

- The custom error view is missing. No views directory is committed, so rendering falls back to the standard Laravel error page after diagnosis work has already happened. The welcome view is missing too.
- The handler intercepts every exception in local debug requests, including validation, authentication, authorisation, not found, and API errors. Expected redirects, status codes, and JSON responses are not preserved.
- Sanitised is a claim, not a filter. Exception message, absolute file path, line, and five non-vendor trace frames are sent, and trace frames can carry function arguments containing secrets, personal data, SQL bindings, or whole objects. No redaction pass exists. Local data still leaves the machine.
- The prompt omits exception class, error code, previous exception chain, source snippet, route, request method, and PHP and Laravel versions, so the suggested fix is ungrounded prose with no diff, test, confidence, or documentation citation.
- Mock mode is the default when the key is absent and always blames a syntax error or missing variable at line 42. The mock strings are labelled, which is honest, but they do not prove the display path. An empty key does not select mock mode.
- Malformed model JSON can decode to null and raise a type error against the array return type. The handler catches Exception only, not Throwable, so the explainer can mask the original error. There is no reply schema validation, timeout, retry, or diagnosis cache.
- The local environment and debug gate is the right outer boundary, but environment labels can be wrong and shared staging can be mislabelled. Explicit opt in and redaction are still required.
- Composer declares type project with no service provider, package discovery, config, view namespace, or publish tags. Laravel 10 and Laravel 11 exception wiring differ and neither integration is documented or tested.
- The Laravel shell is missing: no artisan, bootstrap, configuration, environment example, base controller, views, lockfile, or tests. The front controller is a mock requiring a bootstrap file that is not committed.
- Earlier README setup text contained a key-shaped value where a placeholder belongs. It has been removed from the current README. Any real key ever committed must be treated as exposed, revoked, and rotated.

## What is in the code

- Exception handler overriding render for local debug requests, with parent fallback on Exception.
- ErrorAI service with labelled mock mode and live JSON mode diagnosis.
- Vendor frame filtering keeping five application frames.
- Web routes for a missing welcome view and a test failure route.
- Requirements document describing the intended Ignition style experience.

## Installation

The committed code cannot assemble until the missing Laravel shell, error view, configuration, and version specific exception wiring are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/Laravel-Error-Explainer-AI.git
cd Laravel-Error-Explainer-AI
composer install
```

Keep it local only, with fixture errors and no real data, until redaction and narrow interception exist.

## Configuration

Environment variable names referenced by the code:

- `OPENAI_API_KEY`
- `APP_ENV`
- `APP_DEBUG`

No environment example, config file, or boot time validation is committed. The key is read directly from the environment with mock as the default. Model name, timeout, cache, and redaction have no configuration. Use placeholders only in documentation, never a real key.

## Testing

No test suite is committed. Before real use, add tests covering validation redirects, JSON errors, 404 responses, production and mislabelled staging gates, missing and empty keys, mock labelling, malformed model JSON, empty choices, provider timeout, hostile exception messages, trace frames carrying secrets, and fallback preserving the original exception.

Dependencies, Laravel, exception rendering, and model diagnosis were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Ship the missing error view with escaped output, exception class, source snippet, frames, previous chain, generated text labelling, and a path back to the standard page.
2. Narrow interception so expected HTTP outcomes, validation redirects, and JSON responses keep framework behaviour, with Laravel 10 and 11 wiring documented separately.
3. Redact before prompting: drop frame arguments, scrub secrets and personal data, shorten paths, and show what will be sent.
4. Ground the prompt with exception class, previous chain, source context, route, and framework versions, and validate the reply schema.
5. Catch Throwable, add timeout and fingerprint caching, and make mock mode echo the real exception with a sample label.
6. Package properly with provider, config, publishable views, discovery, placeholder-only environment example, and the full failure matrix in tests.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Fixture exceptions only in issues and tests, never real stack traces or keys.

## License

MIT, see [LICENSE](LICENSE).
