<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GiftcardController extends Controller
{
    public function pay(Request $request)
    {
        return response()->json(['message' => 'Giftcard payment successful']);
    }
}
