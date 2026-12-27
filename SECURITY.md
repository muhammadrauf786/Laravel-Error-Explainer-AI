# Security Policy

Supported version: v0.1.0, the initial public release.

Diagnosis is gated to local environment with debug enabled, but exception messages, absolute paths, and trace frame arguments are sent to an external model without redaction, and frame arguments can contain secrets or personal data. Every local exception is intercepted, including validation and API errors, the custom error view is missing, and malformed model replies can mask the original error. Earlier README setup text contained a key-shaped value; it was removed from the current README, and any real key ever committed must be revoked and rotated. Do not use this sketch on applications holding real data until redaction, narrow interception, reply validation, and packaging are built. Report security concerns privately through https://muhammadrauf.com/ai-solutions/ with fixture based reproduction details only.
