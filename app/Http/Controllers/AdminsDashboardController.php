<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminsDashboardController extends Controller
{
    // login
    public function Login(){
        return view('admins.auth.login');
    }
    // dashboard
    public function Dashboard(){
        return view('admins.dashboard');
    }
}
