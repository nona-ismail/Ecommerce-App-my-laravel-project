<?php

namespace App\Http\Controllers;
use App\Models\Message;
use Illuminate\Http\Request;


class HomeController extends Controller {
    public function index() {
        return view('front.home');
    }

    public function contact() {
        return view('front.contact');
    }

public function sendMessage(Request $request) {
   $data =$request->validate([
        'name' => ["required","min:3"],
        'email' => ["required","email"],
        'message' => ["required","string", "max:500"]
    ]);
  $message = new Message();
  $message->name = $data['name'];
  $message->email = $data['email'];
  $message->message = $data['message'];
  $message->save();
  return back()->with('success', 'Message sent successfully');
//   dd($message);
}
}