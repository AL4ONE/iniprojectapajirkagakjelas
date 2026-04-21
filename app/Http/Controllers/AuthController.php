<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin(){
        return view("login");
    }

    public function login(Request $request){
    $val = Validator::make($request->all(), [
        "email" => "required",
        "password" => "required",
    ]);

    if($val->fails()){
        return back()->withErrors($val);
    }

    $auth = Auth::attempt([
        "email" => $request->email,
        "password" => $request->password,
    ]);

    if(!$auth){
        return back()->withErrors([
            "message" => "email or password incorrect"
        ]);
    }

    $request->session()->regenerate();
    return redirect()->route("workspaces.index");
    }


    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route("login");
    }
}
