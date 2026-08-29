<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(Request $request): View
    {

        abort_unless($request->user()->isAdmin(), 403);

        return view('admin.dashboard');
    }
}
