<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\Paginator;

abstract class Controller
{
    public function __construct()
    {
        Paginator::useBootstrapFive();
    }
}
