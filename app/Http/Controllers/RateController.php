<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RateController extends Controller
{
    public function cryptoRate()
    {
        return response()->json([
            'btc' => 68000,
            'eth' => 3500,
        ]);
    }

    public function giftcards()
    {
        return response()->json([
            'amazon' => 480,
            'itunes' => 450,
        ]);
    }
}
