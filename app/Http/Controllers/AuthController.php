<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\User;

class AuthController extends Controller{
    public function login(){
        return view('front.auth.login');
    }

public function loginSubmint(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:4',
    ], [
        'email.email' => 'Password and email are not correct',
        'email.required' => 'An email address is required',
        'password.min' => 'Password and email are not correct',
        'password.required' => 'Password and email are not correct',
    ]);

    if (!Auth::attempt($credentials)) {
        return redirect()->back()->withErrors(['password' => 'Password and email are not correct']);
    }

    return redirect()->route('product.index');
}


public function register()
{
    return view('front.auth.register');
}
public function createUser(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'password' => 'required|min:4',
    ]);
    // $data['password']= bcsqrt($request->password);
User::create($data);
    return redirect()->route('auth.login');
}
public function logout(Request $request){
    Auth::logout();
$request->session()->invalidate();
$request->session()->regenerateToken();
    return redirect()->route('auth.login');

}
}    