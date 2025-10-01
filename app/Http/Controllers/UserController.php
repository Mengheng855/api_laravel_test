<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function showLogin(){
        return  view('Auth.login');
    }
    public function showRegister(){
        return  view('Auth.register');
    }
    public function addRegister(Request $req){
        $data=$req->validate([
            "name"=>"required|string",
            "email"=>"required",
            "password"=>"required|min:6",
        ]);
        $data['password']=Hash::make($req->password);
        $insert=User::create($data);
        if($insert){
            return redirect('/');
        }
    }
    public function addLogin(Request $request){
         $email=$request->email;
        $password=$request->password;
         if (Auth::attempt(['email'=>$email,'password'=>$password])) {
            if (Auth::user()->role == 0) {
                return redirect('/user');
            } else {
                return redirect('/admin');
            }
        }
    }
}
