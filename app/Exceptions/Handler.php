<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Laravel\Lumen\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that should not be reported.
     *
     * @var array
     */
    protected $dontReport = [
        AuthorizationException::class,
        HttpException::class,
        ModelNotFoundException::class,
        ValidationException::class,
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Throwable  $exception
     * @return void
     *
     * @throws \Exception
     */
    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response (selalu JSON).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $exception)
    {
        // Error dari $this->validate() (422) tetap ditangani bawaan Lumen
        if ($exception instanceof ValidationException) {
            return parent::render($request, $exception);
        }

        $status  = Response::HTTP_INTERNAL_SERVER_ERROR;
        $message = 'HTTP_INTERNAL_SERVER_ERROR';
        $headers = [];

        if ($exception instanceof MethodNotAllowedHttpException) {
            $status  = Response::HTTP_METHOD_NOT_ALLOWED;
            $message = 'HTTP_METHOD_NOT_ALLOWED';
            $headers = $exception->getHeaders();
        } elseif ($exception instanceof NotFoundHttpException || $exception instanceof ModelNotFoundException) {
            $status  = Response::HTTP_NOT_FOUND;
            $message = 'HTTP_NOT_FOUND';
        } elseif ($exception instanceof AuthorizationException) {
            $status  = Response::HTTP_FORBIDDEN;
            $message = 'HTTP_FORBIDDEN';
        } elseif ($exception instanceof HttpException) {
            $status  = $exception->getStatusCode();
            $message = $exception->getMessage() ?: 'HTTP_ERROR';
            $headers = $exception->getHeaders();
        } elseif (env('APP_DEBUG')) {
            // Error tak terduga: detail hanya ditampilkan saat APP_DEBUG=true
            $message = $exception->getMessage();
        }

        return response()->json([
            'success' => false,
            'status'  => $status,
            'message' => $message,
        ], $status, $headers);
    }
}
