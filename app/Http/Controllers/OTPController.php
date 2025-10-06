<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OTPController extends Controller
{
    public function send(Request $request)
    {
      
        return response()->json(['message' => 'OTP sent to email']);
    }

    public function verify(Request $request)
    {
      
        return response()->json(['message' => 'OTP verified successfully']);
    }
}
