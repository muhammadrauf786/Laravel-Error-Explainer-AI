# Laravel Error Explainer AI

A Developer Experience (DX) tool for Laravel. Instead of staring at cryptic stack traces, this package intercepts local exceptions, sends the sanitized stack trace to OpenAI, and displays a plain-English explanation of why the code failed along with a suggested fix.

## Features
- **Global Exception Hook:** Overrides Laravel's default error rendering in `App\Exceptions\Handler`.
- **Intelligent Parsing:** Strips out bloated vendor files from the stack trace to save tokens and focus the AI on your actual application code.
- **Strict Environment Checks:** Only runs when `APP_ENV=local`. Absolutely disabled in production to prevent sensitive data leaks.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Set your environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Update `.env`:
   ```text
   APP_ENV=local
   APP_DEBUG=true
   OPENAI_API_KEY="sk-..."
   ```
4. Start the server:
   ```bash
   php artisan serve
   ```
   *Note: Just throw an exception in a route (e.g., `throw new Exception("Test error");`) to see the AI diagnosis page.*
