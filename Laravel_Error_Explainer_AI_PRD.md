# Product Requirements Document (PRD)

**Project Title:** Laravel Error Explainer AI
**Category:** PHP/Laravel - AI SaaS
**Target Audience:** Laravel Developers.

## 1. Executive Summary & Objective
Laravel's standard Ignition error page is great, but sometimes exceptions are cryptic. The "Laravel Error Explainer AI" is a custom package that hooks into Laravel's Exception Handler. When an error occurs (e.g., `MethodNotFoundException`), it sends the stack trace to the LLM and injects a "Plain English Explanation" and a "Suggested Fix" directly into the local error view.

## 2. Core Features & Capabilities
- **Exception Hooking:** Overrides the `report` or `render` method in `App\Exceptions\Handler.php`.
- **Stack Trace Parsing:** Strips vendor/framework files from the stack trace to focus only on the user's `app/` code to save LLM tokens.
- **Dev UI Injection:** Renders a custom Blade view mimicking the Ignition error page, but with the AI's diagnosis prominently displayed.

## 3. Technical Specifications & Architecture
- **Language/Framework:** PHP 8.2+, Laravel 10/11.
- **Paradigm:** Developer Tooling / Error Handling.
- **Dependencies:** `openai-php/client`.

### 3.1 Required Directory Structure
```text
Laravel_Error_Explainer_AI/
├── Laravel_Error_Explainer_AI_PRD.md
├── README.md
├── composer.json
├── .gitignore
├── LICENSE
├── app/
│   ├── Exceptions/Handler.php
│   └── Services/ErrorAI.php
├── public/
│   └── index.php
└── routes/
    └── web.php
```

## 4. Organic Git & Anti-Bot Strategy
- **README Style:** "Developer Experience (DX)" style.
- **Commit Strategy (Backdating Script):**
  - **Commit 1:** Message: `Start Laravel Error Explainer`.
  - **Commit 2:** Message: `Hook into global Exception Handler to intercept errors`.
  - **Commit 3:** Message: `Add LLM diagnosis engine and custom error Blade view`.

## 5. Security & Edge Cases
- **Production Safety:** Sending stack traces to a 3rd party AI in a production environment will leak database passwords, API keys, and server paths. This package MUST strictly check `if (app()->environment('local'))` and completely disable itself in production environments.
