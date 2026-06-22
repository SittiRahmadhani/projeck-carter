<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests;

    /**
     * Prevent direct instantiation.
     */
    public function __construct()
    {
        //
    }

    /**
     * Helper to satisfy static analysis for request injection.
     */
    protected function request(): Request
    {
        return request();
    }
}

