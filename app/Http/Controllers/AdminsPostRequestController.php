<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminsPostRequestController extends Controller
{
    // login
    public function Login(){
        if(!DB::table('admins')->where('tag',request('id'))->exists()){
            return response()->json([
                'message' => 'Admin not found',
                'status' => 'error'
            ]);
        }
        $admin=DB::table('admins')->where('tag',request('id'))->first();
        if(!Hash::check(request('password'),$admin->password)){
            return response()->json([
                'message' => 'Invalid password',
                'status' => 'error'
            ]);
        }
        Auth::guard('admins')->loginUsingId($admin->id);
        return response()->json([
            'message' => 'Login successfull,redirecting....',
            'status' => 'success',
            'url' => url('admins/dashboard')
        ]);

    }
}
