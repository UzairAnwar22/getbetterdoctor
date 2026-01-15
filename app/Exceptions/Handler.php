<?php

namespace App\Exceptions;

use Exception;
use Throwable;
use ErrorException;
use App\Traits\ApiResponse;
use Illuminate\Database\QueryException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

class Handler extends ExceptionHandler
{
    use ApiResponse;

    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    public function register()
    {
        //
    }

    public function render($request, Throwable $e)
    {
        $route = $request->url();
        $method = $request->method();
        $isLocal = env('APP_ENV') === 'local';
        $isApiRequest = $request->expectsJson() || strpos($route, 'api/') !== false;

        $errorResponse = [
            'route' => $route,
            'method' => $method,
            'status' => 'Error',
            'trace' => [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ],
        ];

        if ($isApiRequest) {

            if ($e instanceof MethodNotAllowedHttpException) {
                return $this->error([], "Method is not allowed.", 405);
            } elseif ($e instanceof NotFoundHttpException) {
                return $this->error([], "[{$method}] {$route} route not found for this resource.", 404);
            } elseif($e instanceof ModelNotFoundException){
                return $this->exception($e, null, 500, $errorResponse);
            } elseif ($e instanceof ValidationException) {
                return $this->error($e->errors(), $e->validator->errors()->first(), 422);
            } elseif ($e instanceof AuthenticationException) {
                return $this->error([], "Unauthenticated access! Token required to access this resource.", 401);
            } elseif ($e instanceof AuthorizationException) {
                return $this->error([], "Unauthorized access! You don't have permission to access this resource.", 403);
            } elseif ($e instanceof QueryException) {
                return $this->exception($e, "Something went wrong with the database!", 500);
            } elseif ($e instanceof TokenMismatchException) {
                return $this->error([], "Token Mismatch", 400);
            } elseif ($e instanceof HttpException || $e instanceof ErrorException || $e instanceof Exception) {
                return $this->exception($e, null, 500, $errorResponse);
            }
        }

        return parent::render($request, $e);
    }
}
