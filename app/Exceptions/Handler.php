<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use App\Services\ErrorAI;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        // Only run our AI explainer in local environments
        if (app()->environment('local') && config('app.debug')) {
            try {
                $errorAI = new ErrorAI();
                $diagnosis = $errorAI->diagnose($e);

                // We could render a custom view here
                // For demonstration, we just return a JSON or basic HTML response
                return response()->view('errors.custom_ai', [
                    'exception' => $e,
                    'diagnosis' => $diagnosis,
                ], 500);
            } catch (\Exception $aiException) {
                // If AI fails, fallback to standard Laravel error page
                return parent::render($request, $e);
            }
        }

        return parent::render($request, $e);
    }
}
