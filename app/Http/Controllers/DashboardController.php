<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

abstract class DashboardController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;

    protected function authorize($role)
    {
        if (auth()->user()->role !== $role) {
            abort(403, 'Unauthorized access to this dashboard');
        }
    }
}
