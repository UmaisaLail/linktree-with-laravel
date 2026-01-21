<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $user = auth()->user();
        $user->load('links');
        $totalLinks = $user->links->count();
        return view('dashboard', compact('user', 'totalLinks'));
    }
}
