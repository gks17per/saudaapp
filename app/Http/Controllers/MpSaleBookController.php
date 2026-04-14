<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MpSaleBookController extends Controller
{
    public function index(Request $request)
    {
        return view('mp_salebook.index');
    }

}
