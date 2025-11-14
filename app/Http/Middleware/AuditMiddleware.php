<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * TASK-021: Audit Middleware
 * Automatically logs sensitive actions
 */
class AuditMiddleware
{
    /**
     * Actions that should be audited
     */
    private array $auditableActions = [
        'POST', 'PUT', 'PATCH', 'DELETE'
    ];

    /**
     * Routes that should NOT be audited (to avoid noise)
     */
    private array $excludedRoutes = [
        'login',
        'logout',
        'password',
        'api/summary',
        'check-prerequisites',
    ];

    /**
     * Handle an incoming request
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only audit certain HTTP methods
        if (!in_array($request->method(), $this->auditableActions)) {
            return $response;
        }

        // Skip if route is excluded
        if ($this->shouldExclude($request)) {
            return $response;
        }

        // Only log if user is authenticated
        if (!Auth::check()) {
            return $response;
        }

        // Only log successful responses
        if ($response->getStatusCode() >= 400) {
            return $response;
        }

        // Log the action
        $this->logAction($request);

        return $response;
    }

    /**
     * Check if route should be excluded from auditing
     */
    private function shouldExclude(Request $request): bool
    {
        $path = $request->path();
        
        foreach ($this->excludedRoutes as $excluded) {
            if (str_contains($path, $excluded)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Log the action to audit log
     */
    private function logAction(Request $request): void
    {
        $action = $this->determineAction($request);
        
        // Extract model info from route if available
        $modelType = null;
        $modelId = null;

        $routeParameters = $request->route()?->parameters() ?? [];
        foreach ($routeParameters as $key => $value) {
            if (is_object($value) && method_exists($value, 'getKey')) {
                $modelType = get_class($value);
                $modelId = $value->getKey();
                break;
            }
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'changes' => json_encode([
                'route' => $request->route()?->getName(),
                'method' => $request->method(),
                'path' => $request->path(),
                'input' => $this->sanitizeInput($request->except(['password', 'password_confirmation', '_token'])),
            ]),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }

    /**
     * Determine action name from request
     */
    private function determineAction(Request $request): string
    {
        $routeName = $request->route()?->getName() ?? '';
        $method = $request->method();

        // Try to extract action from route name
        if (str_contains($routeName, '.store') || str_contains($routeName, '.create')) {
            return 'created';
        }

        if (str_contains($routeName, '.update') || str_contains($routeName, '.edit')) {
            return 'updated';
        }

        if (str_contains($routeName, '.destroy') || str_contains($routeName, '.delete')) {
            return 'deleted';
        }

        // Specific actions
        if (str_contains($routeName, 'force-add')) {
            return 'force_add';
        }

        if (str_contains($routeName, 'force-drop')) {
            return 'force_drop';
        }

        if (str_contains($routeName, 'enroll')) {
            return 'enrolled';
        }

        if (str_contains($routeName, 'drop')) {
            return 'dropped';
        }

        // Default to method
        return strtolower($method);
    }

    /**
     * Sanitize input data (remove sensitive fields)
     */
    private function sanitizeInput(array $input): array
    {
        $sensitiveFields = [
            'password',
            'password_confirmation',
            'current_password',
            'new_password',
            'token',
            'api_key',
            'secret',
        ];

        foreach ($sensitiveFields as $field) {
            if (isset($input[$field])) {
                $input[$field] = '***REDACTED***';
            }
        }

        return $input;
    }
}

