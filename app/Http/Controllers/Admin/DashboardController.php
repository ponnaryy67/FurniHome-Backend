<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(string $page)
    {
        $view = $page === 'overview' ? 'admin.index' : 'admin.list';

        return view($view, ['page' => $page]);
    }
}


