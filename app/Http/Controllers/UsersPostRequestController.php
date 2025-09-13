<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


use function PHPSTORM_META\map;

class UsersPostRequestController extends Controller
{
    // register 
    public function Register(){
        if(DB::table('users')->where('email',request('email'))->exists()){
            return response()->json([
                'message' => 'Email address has been taken',
                'status' => 'error'
            ]);
        }
         if(DB::table('users')->where('username',request('username'))->exists()){
            return response()->json([
                'message' => 'Username has been taken',
                'status' => 'error'
            ]);
        }
        if(!Hash::check(request('confirm'),Hash::make(request('password')))){
          return response()->json([
            'message' => 'Password and confirm password must match',
            'status' => 'error'
          ]);  
        }
        DB::table('users')->insert([
            'email' => request('email'),
            'username' => request('username'),
            'name' => request('name'),
            'type' => request('type'),
            'password' => Hash::make(request('password')),
            'status' => 'active',
            'updated' => Carbon::now(),
            'date' => Carbon::now()
        ]);
        return response()->json([
            'message' => 'Registration successfull,redirecting....',
            'status' => 'success',
            'url' => url('login')
        ]);
        
    }
    // login
    public function Login(){
        if(!DB::table('users')->where('username',request('id'))->orWhere('email',request('id'))->exists()){
            return response()->json([
                'message' => 'User not found',
                'status' => 'error'
            ]);
        }
        $user=DB::table('users')->where('username',request('id'))->orWhere('email',request('id'))->first();
    
        if(!Hash::check(request('password'),$user->password)){
            return response()->json([
                'message' => 'Incorrect password',
                'status' => 'error'
            ]);
        }
        Auth::guard('users')->loginUsingId($user->id);
        return response()->json([
            'message' => 'Login successfull,redirecting....',
            'status' => 'success',
            'url' => url('users/dashboard')
        ]);
    }
}
