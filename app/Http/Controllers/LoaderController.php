<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoaderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
    
        if (!$user || !$user->hasRole('admin')) {
            abort(404);
        }
    
        return view('admin.pack-loader');
    }
}
