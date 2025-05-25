<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class Usercontroller extends Controller
{
   public function ViewLogin(){
    return view('login');
   }
   public function viewmenu(){
      return view('menu');
     }
   public function ViewRegister(){
      return view('register');
     }
     public function register(Request $request) 
     {
         
             $input = $request->all();
             $input['password'] = Hash::make($input['password']);
             $user = User::create($input);
             $accessToken = $user->createToken('authToken')->accessToken;
             
             // تعريف المصادقة باستخدام بيانات المستخدم الجديد
             if (Auth::attempt(['email' => $input['email'], 'password' => $input['password']])) {
                 $user = Auth::user();
             
         
             return redirect('/');
                            
         } 
         else {
             return redirect('/')->withErrors("Validation failed");
         }
     }
 public function login(Request $request)
 {
     $credentials = $request->only('email', 'password');
     
     if (Auth::attempt($credentials)) {
         $user = Auth::user();
 
         return redirect('/');
     } else {
         return back()->withErrors("email or password fail");
     }
 }
 public function logout(Request $request,$id =null) {
     Auth::logout(); 
     User::findOrFail($id); 
     $request->session()->invalidate();
     return redirect('/');
 }
}
