# Contributing

Thanks for your interest in the Laravel Error Explainer AI sketch.

## Setup

- PHP 8.2 or newer, Laravel 10 or 11
- Fixture exceptions only, never real stack traces, data, or keys
- Interception scope, redaction, and fallback behaviour need tests before prompt wording changes

## Process

- Open an issue first for handler, redaction, view, or packaging changes.
- Add tests for validation, JSON, production gate, malformed replies, and secret-bearing traces.
- Mock output must stay labelled and must not pretend to diagnose.
