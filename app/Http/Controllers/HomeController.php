<?php

namespace App\Http\Controllers;

use App\Models\LocalDispatch;
use App\Models\Party;
use App\Models\Plant;
use App\Models\Purchase;
use App\Models\SaleBook;
use App\Models\SikaDispatch;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $plantCount = Plant::count();
        $partyCount = Party::count();
        $purchaseCount = purchase::count();
        $saleCount = SaleBook::count();
        $localtmtdoCount = LocalDispatch::where('status', 'approved')->count();
        $sikadoCount = SikaDispatch::where('status', 'approved')->count();

        // Pass the counts to the view using compact
        return view('dashboard', compact('plantCount', 'partyCount','purchaseCount', 'saleCount', 'localtmtdoCount', 'sikadoCount'));
    }
}
