<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    // For tmt
    public function tmt(Request $request)
    {
        return view('order.tmt.index');
    }

    // For Sika
    public function sika(Request $request)
    {
        return view('order.sika.index');
    }
}
