<?php
declare(strict_types=1);

namespace App\Exceptions;

use App\Exceptions\Domain\ApiDomainException;
use App\Exceptions\Domain\Users\AccountSuspendedException;
use App\Http\Middleware\SetLocale;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class ApiExceptionRenderer
{
    public function render(Throwable $e, Request $request): ?JsonResponse
    {
        if ($e instanceof HttpResponseException || ! $this->isApiRequest($request)) {
            return null;
        }

        SetLocale::apply($request);

        if ($e instanceof ValidationException) {
            return response()->json([
                'message' => __('errors.validation'),
                'errors' => $e->errors(),
            ], 422);
        }

        $status = $this->status($e);
        $payload = [
            'message' => $e instanceof ApiDomainException
                ? $e->localizedMessage()
                : $this->message($status),
        ];

        if ($e instanceof AccountSuspendedException) {
            $payload['code'] = 'account_suspended';
        }

        if ($status === 503 && config('app.debug')) {
            $payload['debug'] = $this->debugPayload($e);
        }

        return response()->json($payload, $status);
    }

    private function isApiRequest(Request $request): bool
    {
        return $request->is('api/*') || $request->expectsJson();
    }

    private function status(Throwable $e): int
    {
        if ($e instanceof ApiDomainException) {
            return $e->status();
        }

        if ($e instanceof AuthenticationException) {
            return 401;
        }

        if ($e instanceof AuthorizationException) {
            return 403;
        }

        if ($e instanceof ModelNotFoundException) {
            return 404;
        }

        if ($e instanceof HttpExceptionInterface) {
            $status = $e->getStatusCode();

            return $status >= 500 ? 503 : $status;
        }

        return 503;
    }

    private function message(int $status): string
    {
        return match ($status) {
            401 => __('errors.unauthenticated'),
            403 => __('errors.forbidden'),
            404 => __('errors.not_found'),
            422 => __('errors.validation'),
            429 => __('errors.too_many_requests'),
            503 => __('errors.service_unavailable'),
            default => $status >= 500
                ? __('errors.service_unavailable')
                : __('errors.bad_request'),
        };
    }

    /**
     * @return array{exception: class-string<Throwable>, message: string, file: string, line: int, trace: list<array<string, mixed>>}
     */
    private function debugPayload(Throwable $e): array
    {
        return [
            'exception' => $e::class,
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => collect($e->getTrace())
                ->map(fn (array $frame): array => Arr::except($frame, ['args']))
                ->values()
                ->all(),
        ];
    }
}
