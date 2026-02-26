<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Symfony\Component\HttpKernel\Exception\HttpException;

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
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
            // If it's not in local environment
        if (!app()->environment('local')) {
            return redirect('/');
        }
        });
    }
    
     
    public function render($request, Throwable $e)
    {
    
	/*if ($this->isHttpException($e)) {
    if ($e->getStatusCode() == 404) {
    return redirect()->route('home');
    }
    }
    
    // Handle 500 Internal Server Error
    if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException && $e->getStatusCode() == 500) {
    return redirect()->route('home');
    }
    
    // Generic check for any other type of 500 error
    if ($e instanceof Throwable) {
    return redirect()->route('home');
    }
    */
    
    return parent::render($request, $e);
    }

}
