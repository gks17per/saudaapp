<?php

namespace App\Http\Controllers;

use App\Models\Party;
use App\Models\PaymentCheck;
use App\Models\Plant;
use App\Models\Purchase;
use App\Models\SaleBook;
use App\Models\SaleBookSauda;
use App\Models\SaleCheck;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillingController extends Controller
{
    //public function index()
    //{
    //    $salesaudas = SaleBookSauda::where('status', 1)
    //        ->orderBy('dispatch_date', 'asc')
    //        ->get();
    //    return view('billing.index', compact('salesaudas'));
    //}

    public function index_old($id = null)
    {
        $plants = Plant::whereHas('purchases.saleBookSaudas')->pluck('plant_name', 'id');
        $parties = Party::whereHas('salebooks.saleBookSaudas')->pluck('name', 'id');
        $query = SaleBookSauda::where('status', 1)
            ->orderBy('dispatch_date', 'desc');

        if ($id) {
            if (request()->has('type') && request()->input('type') == 'plant') {
                $query->whereHas('purchase', function ($q) use ($id) {
                    $q->where('plant_id', $id);
                });
            } elseif (request()->has('type') && request()->input('type') == 'party') {
                $query->whereHas('saleBook', function ($q) use ($id) {
                    $q->where('party_id', $id);
                });
            }
        }

        //$salesaudas = $query->get();
        $salesaudas = $query->paginate(100);
        return view('billing.index', compact('salesaudas','plants','parties'));
    }

    public function index($id = null)
    {
        $plants = Plant::whereHas('purchases.saleBookSaudas')->pluck('plant_name', 'id');
        $parties = Party::whereHas('salebooks.saleBookSaudas')->pluck('name', 'id');

        // Start building the query
        $query = SaleBookSauda::where('status', 1);

        // Filter for dispatch_date within current and previous two months
        $startOfThreeMonthsAgo = now()->subMonths(2)->startOfMonth();
        $endOfCurrentMonth = now()->endOfMonth();
        $query->whereBetween('dispatch_date', [$startOfThreeMonthsAgo, $endOfCurrentMonth]);

        // Additional filtering based on the provided ID
        if ($id) {
            if (request()->has('type') && request()->input('type') == 'plant') {
                $query->whereHas('purchase', function ($q) use ($id) {
                    $q->where('plant_id', $id);
                });
            } elseif (request()->has('type') && request()->input('type') == 'party') {
                $query->whereHas('saleBook', function ($q) use ($id) {
                    $q->where('party_id', $id);
                });
            }
        }

        // Order the results by dispatch_date
        $salesaudas = $query->orderBy('dispatch_date', 'desc')->paginate(100);

        return view('billing.index', compact('salesaudas', 'plants', 'parties'));
    }



    public function index_ubs2($id = null)
    {
        $plants = Plant::whereHas('purchases.saleBookSaudas')->pluck('plant_name', 'id');
        $parties = Party::whereHas('salebooks.saleBookSaudas')->pluck('name', 'id');
        $query = SaleBookSauda::where('status', 1)
            ->orderBy('dispatch_date', 'desc');

        // Add the filter for trade_type = 0
        $query->whereHas('saleBook', function ($q) {
            $q->where('trade_type', 0);
        });

        if ($id) {
            if (request()->has('type') && request()->input('type') == 'plant') {
                $query->whereHas('purchase', function ($q) use ($id) {
                    $q->where('plant_id', $id);
                });
            } elseif (request()->has('type') && request()->input('type') == 'party') {
                $query->whereHas('saleBook', function ($q) use ($id) {
                    $q->where('party_id', $id);
                });
            }
        }

        //$salesaudas = $query->get();
        $salesaudas = $query->paginate(100);
        return view('billing.index_ubs', compact('salesaudas', 'plants', 'parties'));
    }

    public function index_ubs($id = null)
    {
        $plants = Plant::whereHas('purchases.saleBookSaudas')->pluck('plant_name', 'id');
        $parties = Party::whereHas('salebooks.saleBookSaudas')->pluck('name', 'id');

        // Start building the query
        $query = SaleBookSauda::where('status', 1);

        // Filter for dispatch_date within current and previous two months
        $startOfThreeMonthsAgo = now()->subMonths(2)->startOfMonth();
        $endOfCurrentMonth = now()->endOfMonth();
        $query->whereBetween('dispatch_date', [$startOfThreeMonthsAgo, $endOfCurrentMonth]);

        // Add the filter for trade_type = 0
        $query->whereHas('saleBook', function ($q) {
            $q->where('trade_type', 0);
        });

        // Additional filtering based on the provided ID
        if ($id) {
            if (request()->has('type') && request()->input('type') == 'plant') {
                $query->whereHas('purchase', function ($q) use ($id) {
                    $q->where('plant_id', $id);
                });
            } elseif (request()->has('type') && request()->input('type') == 'party') {
                $query->whereHas('saleBook', function ($q) use ($id) {
                    $q->where('party_id', $id);
                });
            }
        }

        // Finally, order the results by dispatch_date
        $salesaudas = $query->orderBy('dispatch_date', 'desc')->paginate(100);

        return view('billing.index_ubs', compact('salesaudas', 'plants', 'parties'));
    }


    public function index_previous_old()
    {
        // Get the start and end dates for the previous month
        $startOfPreviousMonth = Carbon::now()->subMonth()->startOfMonth();
        $endOfPreviousMonth = Carbon::now()->subMonth()->endOfMonth();

        // Get the plants and parties data
        $plants = Plant::whereHas('purchases.saleBookSaudas')->pluck('plant_name', 'id');
        $parties = Party::whereHas('salebooks.saleBookSaudas')->pluck('name', 'id');

        // Query for SaleBookSauda records from the previous month
        $query = SaleBookSauda::where('status', 1)
            ->whereBetween('dispatch_date', [$startOfPreviousMonth, $endOfPreviousMonth])
            ->orderBy('dispatch_date', 'asc');

        // Get all results instead of paginating
        $salesaudas = $query->get();

        return view('billing.index_previous', compact('salesaudas', 'plants', 'parties'));
    }

    public function index_previous(Request $request)
    {
                    // Check if month and year are provided in the request
                    $month = $request->input('month');
                    $year = $request->input('year');

                    // If month and year are not provided, use the previous month
                    if (!$month || !$year) {
                        $startOfPreviousMonth = Carbon::now()->subMonth()->startOfMonth();
                        $endOfPreviousMonth = Carbon::now()->subMonth()->endOfMonth();
                    } else {
                        // If month and year are provided, calculate the start and end dates for that month
                        $startOfPreviousMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
                        $endOfPreviousMonth = Carbon::createFromDate($year, $month, 1)->endOfMonth();
                    }

                    // Get the plants and parties data
                    $plants = Plant::whereHas('purchases.saleBookSaudas')->pluck('plant_name', 'id');
                    $parties = Party::whereHas('salebooks.saleBookSaudas')->pluck('name', 'id');

                    // Query for SaleBookSauda records based on the calculated dates
                    $salesaudas = SaleBookSauda::where('status', 1)
                        ->whereBetween('dispatch_date', [$startOfPreviousMonth, $endOfPreviousMonth])
                        ->orderBy('dispatch_date', 'asc')
                        ->get();

                    return view('billing.index_previous', compact('salesaudas', 'plants', 'parties'));
    }

    public function index_previous_ubs(Request $request)
    {
        // Check if month and year are provided in the request
        $month = $request->input('month');
        $year = $request->input('year');

        // If month and year are not provided, use the previous month
        if (!$month || !$year) {
            $startOfPreviousMonth = Carbon::now()->subMonth()->startOfMonth();
            $endOfPreviousMonth = Carbon::now()->subMonth()->endOfMonth();
        } else {
            // If month and year are provided, calculate the start and end dates for that month
            $startOfPreviousMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $endOfPreviousMonth = Carbon::createFromDate($year, $month, 1)->endOfMonth();
        }

        // Get the plants and parties data
        $plants = Plant::whereHas('purchases.saleBookSaudas')->pluck('plant_name', 'id');
        $parties = Party::whereHas('salebooks.saleBookSaudas')->pluck('name', 'id');

        // Query for SaleBookSauda records based on the calculated dates
        $salesaudas = SaleBookSauda::where('status', 1)
            ->whereHas('saleBook', function ($q) {
                $q->where('trade_type', 0);
            })
            ->whereBetween('dispatch_date', [$startOfPreviousMonth, $endOfPreviousMonth])
            ->orderBy('dispatch_date', 'asc')
            ->get();

        return view('billing.index_previous_ubs', compact('salesaudas', 'plants', 'parties'));
    }

    public function payment($id = null)
    {
        $plants = Plant::whereHas('purchases.saleBookSaudas')->pluck('plant_name', 'id');
        $parties = Party::whereHas('salebooks.saleBookSaudas')->pluck('name', 'id');
         $query = SaleBookSauda::where('status', 1)
            ->orderBy('dispatch_date', 'asc')
            ->orderBy('invoice_number', 'asc')
            ->orderBy('id', 'asc');


        if ($id) {
            if (request()->has('type') && request()->input('type') == 'plant') {
                $query->whereHas('purchase', function ($q) use ($id) {
                    $q->where('plant_id', $id);
                });
            } elseif (request()->has('type') && request()->input('type') == 'party') {
                $query->whereHas('saleBook', function ($q) use ($id) {
                    $q->where('party_id', $id);
                });
            }
        }

        //$salesaudas = $query->get();
        $salesaudas = $query->paginate(30);
        return view('billing.payment', compact('salesaudas','plants','parties'));
    }

    public function recovery($id = null)
    {
        $plants = Plant::whereHas('purchases.saleBookSaudas')->pluck('plant_name', 'id');
        $parties = Party::whereHas('salebooks.saleBookSaudas')->pluck('name', 'id');
        $query = SaleBookSauda::where('status', 1)
            ->orderBy('dispatch_date', 'asc');

        if ($id) {
            if (request()->has('type') && request()->input('type') == 'plant') {
                $query->whereHas('purchase', function ($q) use ($id) {
                    $q->where('plant_id', $id);
                });
            } elseif (request()->has('type') && request()->input('type') == 'party') {
                $query->whereHas('saleBook', function ($q) use ($id) {
                    $q->where('party_id', $id);
                });
            }
        }

        //$salesaudas = $query->get();
        $salesaudas = $query->paginate(30);
        return view('billing.recovery', compact('salesaudas','plants','parties'));
    }

    public function payment_status(SaleBookSauda $saleBookSauda)
    {
        $saleBookSauda->payment_done = !$saleBookSauda->payment_done;
        $saleBookSauda->save();
        $message = $saleBookSauda->payment_done ? 'Payment for Sale Book Sauda marked as received successfully!' : 'Payment for Sale Book Sauda marked as not received successfully!';
        return redirect()->back()->with('success', $message);
    }

    public function recovery_status(SaleBookSauda $saleBookSauda)
    {
        $saleBookSauda->recovery_done = !$saleBookSauda->recovery_done;
        $saleBookSauda->save();
        $message = $saleBookSauda->recovery_done ? 'Recovery for Sale Book Sauda marked as received successfully!' : 'Recovery for Sale Book Sauda marked as not received successfully!';
        return redirect()->back()->with('success', $message);
    }

    public function confirm_status(SaleBookSauda $saleBookSauda, Request $request)
    {
        $saleBookSauda->confirm_status = $request->input('confirm_status');
        $saleBookSauda->save();
        $message = 'Confirmation status for Sale Book Sauda updated to ' . ucwords($saleBookSauda->confirm_status) . ' successfully!';
        return redirect()->back()->with('success', $message);
    }

    public function storePaymentCheck(Request $request)
    {
        $saleBookSaudaId = $request->input('sale_book_sauda_id');
        $billing = $request->input('billing', 0);
        $sale = $request->input('sale', 0);
        $account = $request->input('account', 0);
        $error = $request->input('error', 0);

        // Check if a payment check already exists for this sale book sauda
        $paymentCheck = PaymentCheck::where('sale_book_sauda_id', $saleBookSaudaId)->first();

        if (!$paymentCheck) {
            // Create a new payment check
            $paymentCheck = new PaymentCheck();
            $paymentCheck->sale_book_sauda_id = $saleBookSaudaId;
        }

        // Update the corresponding field
        if ($error) {
            $paymentCheck->billing = 0;
            $paymentCheck->sale = 0;
            $paymentCheck->account = 0;
            $paymentCheck->error = 1;
        } elseif ($billing) {
            if ($paymentCheck->error == 1) {
                $paymentCheck->error = 0;
            }
            $paymentCheck->billing = 1;
        } elseif ($sale) {
            if ($paymentCheck->error == 1) {
                $paymentCheck->error = 0;
            }
            $paymentCheck->sale = 1;
        } elseif ($account) {
            $paymentCheck->account = 1; // Assuming recovery is the correct field for Account
        }

        $paymentCheck->save();

        // Return a success response
        return redirect()->back()->with('success', 'Payment check updated successfully!');
    }

    public function storeSaleCheck(Request $request)
    {
        $saleBookSaudaId = $request->input('sale_book_sauda_id');
        $billing = $request->input('billing', 0);
        $sale = $request->input('sale', 0);
        $recovery = $request->input('recovery', 0);
        $error = $request->input('error', 0);

        // Check if a payment check already exists for this sale book sauda
        $saleCheck = SaleCheck::where('sale_book_sauda_id', $saleBookSaudaId)->first();

        if (!$saleCheck) {
            // Create a new payment check
            $saleCheck = new SaleCheck();
            $saleCheck->sale_book_sauda_id = $saleBookSaudaId;
        }

        // Update the corresponding field
        if ($error) {
            $saleCheck->billing = 0;
            $saleCheck->sale = 0;
            $saleCheck->recovery = 0;
            $saleCheck->error = 1;
        } elseif ($billing) {
            if ($saleCheck->error == 1) {
                $saleCheck->error = 0;
            }
            $saleCheck->billing = 1;
        } elseif ($sale) {
            if ($saleCheck->error == 1) {
                $saleCheck->error = 0;
            }
            $saleCheck->sale = 1;
        } elseif ($recovery) {
            $saleCheck->recovery = 1; // Assuming recovery is the correct field for Account
        }

        $saleCheck->save();

        // Return a success response
        return redirect()->back()->with('success', 'Recovery check updated successfully!');
    }

    public function pending($id = null)
    {
        $states = Party::distinct()->pluck('state');
        $trade = request('trade'); // get the trade type from the URL
        $state = request('state'); // get the state from the URL
        $division = request('division'); // get the division from the URL

        if ($state == 'all') {
            $stateCondition = function ($query) {
                // Do nothing, we want all states
            };
        } else {
            $stateCondition = function ($query) use ($state) {
                $query->where('state', $state);
            };
        }

        $divisionValue = null;
        switch (strtolower($division)) {
            case 'raipur':
                $divisionValue = 0;
                break;
            case 'raigarh':
                $divisionValue = 1;
                break;
            case 'lodha':
                $divisionValue = 2;
                break;
            case 'other':
                $divisionValue = 3;
                break;
            case 'gyanesh':
                $divisionValue = 4;
                break;
            case 'gk':
                $divisionValue = 5;
                break;
            case 'bw/nails':
                $divisionValue = 6;
                break;
            case 'profile sheet':
                $divisionValue = 7;
                break;
            case 'nt cement':
                $divisionValue = 8;
                break;
            case 'rungta':
                $divisionValue = 9;
                break;
            default:
                $divisionValue = null; // or some default value
        }

        if ($divisionValue !== null) {
            $divisionCondition = function ($query) use ($divisionValue) {
                $query->where('division', $divisionValue);
            };
        } else {
            $divisionCondition = function ($query) {
                // Do nothing, we want all divisions
            };
        }

        // Add the status condition
        $statusCondition = function ($query) {
            $query->where('status', 1);
        };

        if ($trade == 'ubs') {
            $saleBooks = SaleBook::where('trade_type', 0)
                ->where($divisionCondition)
                ->whereHas('party', $stateCondition)
                ->where($statusCondition) // Add this line to filter by status
                ->whereNotIn('id', function($query) {
                    $query->select('sale_book_id')
                        ->from('sale_book_saudas')
                        ->groupBy('sale_book_id')
                        ->havingRaw('SUM(qty_booked) + 0.25 >= qty_booked');
                })
                ->get()
                ->sortByDesc(function ($saleBook) {
                    return \Carbon\Carbon::parse($saleBook->order_date)->diffInDays(now());
                });
        } elseif ($trade == 'non-ubs') {
            $saleBooks = SaleBook::where('trade_type', 1)
                ->where($divisionCondition)
                ->whereHas('party', $stateCondition)
                ->where($statusCondition) // Add this line to filter by status
                ->whereNotIn('id', function($query) {
                    $query->select('sale_book_id')
                        ->from('sale_book_saudas')
                        ->groupBy('sale_book_id')
                        ->havingRaw('SUM(qty_booked) + 0.25 >= qty_booked');
                })
                ->get()
                ->sortByDesc(function ($saleBook) {
                    return \Carbon\Carbon::parse($saleBook->order_date)->diffInDays(now());
                });
        } else {
            $saleBooks = SaleBook::where($divisionCondition)
                ->whereHas('party', $stateCondition)
                ->where($statusCondition) // Add this line to filter by status
                ->whereNotIn('id', function($query) {
                    $query->select('sale_book_id')
                        ->from('sale_book_saudas')
                        ->groupBy('sale_book_id')
                        ->havingRaw('SUM(qty_booked) + 0.25 >= qty_booked');
                })
                ->get()
                ->sortByDesc(function ($saleBook) {
                    return \Carbon\Carbon::parse($saleBook->order_date)->diffInDays(now());
                });
        }

        return view('billing.pending', compact('states', 'saleBooks'));
    }


    public function plant_pending_old()
    {
        $plants = Plant::withSum('purchases', 'qty_booked')
            ->withSum('saleBookSaudas', 'qty_booked')
            ->withAvg('purchases', 'rate') // Add this line to calculate average rate
            ->having('purchases_sum_qty_booked', '>', 0)
            ->orderBy('plant_name', 'asc')
            ->get()
            ->transform(function ($plant) {
                $plant->pending_qty = $plant->purchases_sum_qty_booked - $plant->sale_book_saudas_sum_qty_booked;
                return $plant;
            })
            ->sortByDesc('pending_qty'); // Add this line to sort by Left Qty in DESC order

        return view('billing.plant', compact('plants'));
    }

    public function plant_pending()
    {
        $plants = Plant::withSum(['purchases' => function ($query) {
                $query->where('status', 1); // Filter for active purchases
            }], 'qty_booked')
            ->withSum(['saleBookSaudas' => function ($query) {
                $query->whereHas('purchase', function ($q) {
                    $q->where('status', 1); // Only include SaleBookSaudas with active purchases
                });
            }], 'qty_booked')
            ->withAvg(['purchases' => function ($query) {
                $query->where('status', 1); // Filter for active purchases
            }], 'rate') // Add this line to calculate average rate
            ->having('purchases_sum_qty_booked', '>', 0)
            ->orderBy('plant_name', 'asc')
            ->get()
            ->transform(function ($plant) {
                $plant->pending_qty = $plant->purchases_sum_qty_booked - $plant->sale_book_saudas_sum_qty_booked;
                return $plant;
            })
            ->sortByDesc('pending_qty'); // Add this line to sort by Left Qty in DESC order

        return view('billing.plant', compact('plants'));
    }

//-------------------------------------------------------------------------------------------------------

   public function division_report(Request $request)
    {
        $divisions = [
            0 => 'Raipur',
            1 => 'Raigarh',
            2 => 'Lodha',
            3 => 'Other',
            4 => 'Gyanesh',
            5 => 'GK',
            6 => 'Bw/Nails',
            7 => 'Profile Sheet',
            8 => 'NT Cement',
        ]; // Define the divisions with their corresponding numerical values

        $data = []; // Initialize an empty array to store the results

        foreach ($divisions as $division_id => $division_name) {
            $purchases = Purchase::where('division', $division_id)->get();
            $purchase_left_values = [];
            foreach ($purchases as $purchase) {
                $sale_book_sauda_qty_booked = SaleBookSauda::where('purchase_id', $purchase->id)->sum('qty_booked');
                $purchase_left = $purchase->qty_booked - $sale_book_sauda_qty_booked;
                $purchase_left_values[] = $purchase_left;
            }
            $purchase_left = array_sum($purchase_left_values);

            // Calculate sale_left
            $sale_books = SaleBook::where('division', $division_id)
            ->where('status', 0)
            ->get();
            $sale_left_values = [];
            foreach ($sale_books as $sale_book) {
                $sale_book_sauda_qty_booked = SaleBookSauda::where('sale_book_id', $sale_book->id)->sum('qty_booked');
                $sale_left = $sale_book->qty_booked - $sale_book_sauda_qty_booked;
                $sale_left_values[] = $sale_left;
            }
            $sale_left = array_sum($sale_left_values);

            $data[] = [
                'division' => $division_name,
                'purchase_left' => $purchase_left,
                'sale_left' => $sale_left,
            ];
        }

        return view('billing.division', compact('data'));
    }

//-------------------------------------------------------------------------------------------------------

    public function brand_reports(Request $request)
    {
        //$division = request('division', 0);
        $divisionName = request('division');
        $division = ($divisionName == 'raipur') ? 0 : (($divisionName == 'raigarh') ? 1 : (($divisionName == 'lodha') ? 2 : 0));
        $results = DB::select('
            WITH sale_left AS (
            SELECT
                sb.brand_id,
                (SELECT SUM(qty_booked) FROM sale_books WHERE division = ' . $division . ' AND brand_id = sb.brand_id) - COALESCE(SUM(sbs.qty_booked), 0) AS Sale_Left
            FROM
                sale_books sb
                LEFT JOIN sale_book_saudas sbs ON sb.id = sbs.sale_book_id
            WHERE
                sb.division = ' . $division . '
            GROUP BY
                sb.brand_id
            )
            SELECT
            p.plant_name,
            b.name AS brand_name,
            sl.brand_id,
            sl.Sale_Left
            FROM
            sale_left sl
            JOIN brands b ON sl.brand_id = b.id
            JOIN plants p ON b.plant_id = p.id
            order by  b.name asc
        ');

        $pur_results = DB::select('
            WITH purchase_left AS (
            SELECT
            pr.brand_id,
            (SELECT SUM(qty_booked) FROM purchases WHERE division = ' . $division . ' AND brand_id = pr.brand_id) - COALESCE(SUM(sbs.qty_booked), 0) AS purchase_left
                FROM
                purchases pr
                LEFT JOIN sale_book_saudas sbs ON pr.id = sbs.purchase_id
                WHERE
                pr.division = ' . $division . '
                GROUP BY
                pr.brand_id
            )
            SELECT
            p.plant_name,
            b.name AS brand_name, pl.brand_id,
            pl.purchase_left
            FROM
            purchase_left pl
            JOIN brands b ON pl.brand_id = b.id
            JOIN plants p ON b.plant_id = p.id
            order by  b.name asc
        ');
        return view('billing.brand', ['results' => $results, 'pur_results' => $pur_results]);
        //return view('billing.brand', ['results' => $results]);
    }

//-------------------------------------------------------------------------------------------------------

    public function brand_report_old(Request $request)
    {

        $divisionMap = [
            'raipur' => 0,
            'raigarh' => 1,
            'lodha' => 2,
            'other' => 3,
            'gyanesh' => 4,
            'gk' => 5,
            'bw/nails' => 6,
            'profile sheet' => 7,
            'nt cement' => 8,
        ];

        //$division = request('division', 0);
        $divisionName = request('division');
        if (empty($divisionName)) {
            // No division in the URL, return an empty result or a default value
            $results = [];
        } else {
            // Proceed with the calculation
            //$division = ($divisionName == 'raipur') ? 0 : (($divisionName == 'raigarh') ? 1 : (($divisionName == 'lodha') ? 2 : 0));
            $divisionNameLower = strtolower($divisionName);
            $division = $divisionMap[$divisionNameLower] ?? 99;
            $results = DB::select('
                WITH purchase_left AS (
                    SELECT b.name AS brand_name, SUM(pr.qty_booked - COALESCE(sbs.total_qty, 0)) AS purchase_left, 0 AS sale_left
                    FROM  purchases pr
                    INNER JOIN brands b ON pr.brand_id = b.id
                    LEFT JOIN (
                        SELECT purchase_id, SUM(qty_booked) AS total_qty FROM sale_book_saudas GROUP BY purchase_id
                    ) sbs ON pr.id = sbs.purchase_id
                    WHERE pr.division = ' . $division . ' AND (pr.qty_booked - COALESCE(sbs.total_qty, 0)) > 0
                    GROUP BY b.name
                ),

                sale_left AS (
                    SELECT b.name AS brand_name, 0 AS purchase_left, SUM(sb.qty_booked - COALESCE(sbs.total_qty, 0)) AS sale_left
                    FROM sale_books sb
                    INNER JOIN brands b ON sb.brand_id = b.id
                    LEFT JOIN (
                        SELECT sale_book_id, SUM(qty_booked) AS total_qty FROM sale_book_saudas GROUP BY sale_book_id
                    ) sbs ON sb.id = sbs.sale_book_id
                    WHERE sb.division = ' . $division . ' AND sb.status = 1 AND (sb.qty_booked - COALESCE(sbs.total_qty, 0)) > 0
                    GROUP BY b.name
                )

                SELECT brand_name, SUM(purchase_left) AS purchase_left, SUM(sale_left) AS sale_left
                FROM (
                SELECT * FROM purchase_left UNION ALL SELECT * FROM sale_left
                ) AS combined
                GROUP BY brand_name
                ORDER BY brand_name;'
            );
        }

        $division_results = DB::select('
            WITH purchase_left AS (
                SELECT pr.division, SUM(pr.qty_booked - COALESCE(sbs.total_qty, 0)) AS purchase_left
                FROM purchases pr
                LEFT JOIN (
                    SELECT purchase_id, SUM(qty_booked) AS total_qty
                    FROM sale_book_saudas
                    GROUP BY purchase_id
                ) sbs ON pr.id = sbs.purchase_id
                WHERE (pr.qty_booked - COALESCE(sbs.total_qty, 0)) > 0
                GROUP BY pr.division
            ),
            sale_left AS (
                SELECT sb.division, SUM(sb.qty_booked - COALESCE(sbs.total_qty, 0)) AS sale_left
                FROM sale_books sb
                LEFT JOIN (
                    SELECT sale_book_id, SUM(qty_booked) AS total_qty
                    FROM sale_book_saudas
                    GROUP BY sale_book_id
                ) sbs ON sb.id = sbs.sale_book_id
                WHERE sb.status = 1 AND (sb.qty_booked - COALESCE(sbs.total_qty, 0)) > 0
                GROUP BY sb.division
            )
            SELECT pl.division, COALESCE(pl.purchase_left, 0) AS purchase_left, COALESCE(sl.sale_left, 0) AS sale_left
            FROM purchase_left pl LEFT JOIN sale_left sl ON pl.division = sl.division
            ORDER BY pl.division;
        ');
        return view('billing.brand', ['results' => $results, 'divisionName' => $divisionName, 'division_results' => $division_results]);
        //return view('billing.brand', ['results' => $results]);
    }


//-------------------------------------------------------------------------------------------------------

    public function brand_report_old1(Request $request)
    {

        $divisionMap = [
            'raipur' => 0,
            'raigarh' => 1,
            'lodha' => 2,
            'other' => 3,
            'gyanesh' => 4,
            'gk' => 5,
            'bw/nails' => 6,
            'profile sheet' => 7,
            'nt cement' => 8,
            'rungta' => 9
        ];

        //$division = request('division', 0);
        $divisionName = request('division');
        if (empty($divisionName)) {
            // No division in the URL, return an empty result or a default value
            $results = [];
        } else {
            // Proceed with the calculation
            //$division = ($divisionName == 'raipur') ? 0 : (($divisionName == 'raigarh') ? 1 : (($divisionName == 'lodha') ? 2 : 0));
            $divisionNameLower = strtolower($divisionName);
            $division = $divisionMap[$divisionNameLower] ?? 99;
            $results = DB::select('
                WITH purchase_left AS (
                    SELECT b.name AS brand_name, SUM(pr.qty_booked - COALESCE(sbs.total_qty, 0)) AS purchase_left, 0 AS sale_left
                    FROM  purchases pr
                    INNER JOIN brands b ON pr.brand_id = b.id
                    JOIN (
                        SELECT purchase_id, SUM(qty_booked) AS total_qty FROM sale_book_saudas GROUP BY purchase_id
                    ) sbs ON pr.id = sbs.purchase_id
                    WHERE pr.division = ' . $division . ' AND (pr.qty_booked - COALESCE(sbs.total_qty, 0)) > 0 AND pr.status = 1
                    GROUP BY b.name
                ),

                sale_left AS (
                    SELECT b.name AS brand_name, 0 AS purchase_left, SUM(sb.qty_booked - COALESCE(sbs.total_qty, 0)) AS sale_left
                    FROM sale_books sb
                    INNER JOIN brands b ON sb.brand_id = b.id
                    JOIN (
                        SELECT sale_book_id, SUM(qty_booked) AS total_qty FROM sale_book_saudas GROUP BY sale_book_id
                    ) sbs ON sb.id = sbs.sale_book_id
                    WHERE sb.division = ' . $division . ' AND sb.status = 1 AND (sb.qty_booked - COALESCE(sbs.total_qty, 0)) > 0
                    GROUP BY b.name
                )

                SELECT brand_name, SUM(purchase_left) AS purchase_left, SUM(sale_left) AS sale_left,
                SUM(purchase_left) - SUM(sale_left) AS difference
                FROM (
                SELECT * FROM purchase_left UNION ALL SELECT * FROM sale_left
                ) AS combined
                GROUP BY brand_name
                ORDER BY difference desc;'
            );
        }

        $division_results = DB::select('
            WITH purchase_left AS (
                SELECT pr.division, SUM(pr.qty_booked - COALESCE(sbs.total_qty, 0)) AS purchase_left
                FROM purchases pr
                LEFT JOIN (
                    SELECT purchase_id, SUM(qty_booked) AS total_qty
                    FROM sale_book_saudas
                    GROUP BY purchase_id
                ) sbs ON pr.id = sbs.purchase_id
                WHERE (pr.qty_booked - COALESCE(sbs.total_qty, 0)) > 0 AND pr.status = 1
                GROUP BY pr.division
            ),
            sale_left AS (
                SELECT sb.division, SUM(sb.qty_booked - COALESCE(sbs.total_qty, 0)) AS sale_left
                FROM sale_books sb
                LEFT JOIN (
                    SELECT sale_book_id, SUM(qty_booked) AS total_qty
                    FROM sale_book_saudas
                    GROUP BY sale_book_id
                ) sbs ON sb.id = sbs.sale_book_id
                WHERE sb.status = 1 AND (sb.qty_booked - COALESCE(sbs.total_qty, 0)) > 0
                GROUP BY sb.division
            )
            SELECT d.division,
                COALESCE(pl.purchase_left, 0) AS purchase_left,
                COALESCE(sl.sale_left, 0) AS sale_left
            FROM (SELECT DISTINCT division FROM purchases UNION SELECT DISTINCT division FROM sale_books) d
            LEFT JOIN purchase_left pl ON d.division = pl.division
            LEFT JOIN sale_left sl ON d.division = sl.division
            ORDER BY d.division;
        ');

        return view('billing.brand', ['results' => $results, 'divisionName' => $divisionName, 'division_results' => $division_results]);
        //return view('billing.brand', ['results' => $results]);
    }


    public function brand_report(Request $request)
    {

        $divisionMap = [
            'raipur' => 0,
            'raigarh' => 1,
            'lodha' => 2,
            'other' => 3,
            'gyanesh' => 4,
            'gk' => 5,
            'bw/nails' => 6,
            'profile sheet' => 7,
            'nt cement' => 8,
            'rungta' => 9
        ];

        //$division = request('division', 0);
        $divisionName = request('division');
        if (empty($divisionName)) {
            // No division in the URL, return an empty result or a default value
            $results = [];
        } else {
            // Proceed with the calculation
            //$division = ($divisionName == 'raipur') ? 0 : (($divisionName == 'raigarh') ? 1 : (($divisionName == 'lodha') ? 2 : 0));
            $divisionNameLower = strtolower($divisionName);
            $division = $divisionMap[$divisionNameLower] ?? 99;
            $results = DB::select(
                '
                WITH purchase_left AS (
                    SELECT b.name AS brand_name, SUM(pr.qty_booked - COALESCE(sbs.total_qty, 0)) AS purchase_left, 0 AS sale_left
                    FROM  purchases pr
                    INNER JOIN brands b ON pr.brand_id = b.id
                    LEFT JOIN (
                        SELECT purchase_id, SUM(qty_booked) AS total_qty FROM sale_book_saudas where status = 1 GROUP BY purchase_id
                    ) sbs ON pr.id = sbs.purchase_id
                    WHERE pr.division = ' . $division . ' AND pr.status = 1
                    GROUP BY b.name
                ),

                sale_left AS (
                    SELECT b.name AS brand_name, 0 AS purchase_left, SUM(sb.qty_booked - COALESCE(sbs.total_qty, 0)) AS sale_left
                    FROM sale_books sb
                    INNER JOIN brands b ON sb.brand_id = b.id
                    LEFT JOIN (
                        SELECT sale_book_id, SUM(qty_booked) AS total_qty FROM sale_book_saudas where status = 1 GROUP BY sale_book_id
                    ) sbs ON sb.id = sbs.sale_book_id
                    WHERE sb.division = ' . $division . ' AND sb.status = 1
                    GROUP BY b.name
                )

                SELECT brand_name, SUM(purchase_left) AS purchase_left, SUM(sale_left) AS sale_left,
                SUM(purchase_left) - SUM(sale_left) AS difference
                FROM (
                    SELECT * FROM purchase_left UNION ALL SELECT * FROM sale_left
                ) AS combined
                GROUP BY brand_name
                HAVING SUM(purchase_left) > 0 OR SUM(sale_left) > 0
                ORDER BY brand_name;'
            );
        }

        $division_results = DB::select('
            WITH purchase_left AS (
                SELECT pr.division, SUM(pr.qty_booked - COALESCE(sbs.total_qty, 0)) AS purchase_left, 0 AS sale_left
                FROM purchases pr
                LEFT JOIN (
                        SELECT purchase_id, SUM(qty_booked) AS total_qty
                        FROM sale_book_saudas
                        GROUP BY purchase_id
                    ) sbs ON pr.id = sbs.purchase_id
                WHERE pr.status = 1
                GROUP BY pr.division
            ),

            sale_left AS (
                SELECT sb.division, 0 as purchase_left, SUM(sb.qty_booked - COALESCE(sbs.total_qty, 0)) AS sale_left
                FROM sale_books sb
                LEFT JOIN (
                    SELECT sale_book_id, SUM(qty_booked) AS total_qty
                    FROM sale_book_saudas
                    GROUP BY sale_book_id
                ) sbs ON sb.id = sbs.sale_book_id
                WHERE sb.status = 1
                GROUP BY sb.division
            )


            SELECT d.division,
                COALESCE(pl.purchase_left, 0) AS purchase_left,
                COALESCE(sl.sale_left, 0) AS sale_left
            FROM (SELECT DISTINCT division FROM purchases UNION SELECT DISTINCT division FROM sale_books) d
            LEFT JOIN purchase_left pl ON d.division = pl.division
            LEFT JOIN sale_left sl ON d.division = sl.division
            ORDER BY d.division;
        ');

        return view('billing.brand', ['results' => $results, 'divisionName' => $divisionName, 'division_results' => $division_results]);
        //return view('billing.brand', ['results' => $results]);
    }

//-------------------------------------------------------------------------------------------------------

    public function add_date($id)
    {
        // Retrieve the sale book record by id or fail if not found
        $salebook = SaleBookSauda::findOrFail($id);

        // Pass the record to the view (with dates and id accessible)
        return view('billing.add_date', [
            'upload_date' => $salebook->upload_date,
            'payment_date' => $salebook->payment_date,
            'salebook_id' => $salebook->id,
        ]);
    }


    public function date_store(Request $request)
    {
        // Validate incoming data
        $validated = $request->validate([
            'salebook_id' => 'required|integer|exists:sale_book_saudas,id',
            'upload_date' => 'required|date',
            'payment_date' => 'nullable|date',
        ]);
        // Retrieve the sale book record
        $salebook = SaleBookSauda::findOrFail($validated['salebook_id']);
        // Update the record with new dates
        $salebook->upload_date = $validated['upload_date'];
        $salebook->payment_date = $validated['payment_date'];
        // Save changes
        $salebook->save();
        // Redirect back with success message
        return redirect()->route('billing.index_ubs')
                         ->with('success', 'Dates updated successfully!');
    }

    public function recentSaudaEntry(Request $request)
    {
        $yesterday = Carbon::yesterday()->toDateString();

        $query = SaleBookSauda::where('status', 1)
            ->orderBy('dispatch_date', 'asc')
            ->orderBy('id', 'asc');

        // ✅ if filter date is given → from that date to yesterday
        if ($request->filled('fromDate')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->fromDate)->startOfDay(),
                Carbon::parse($yesterday)->endOfDay()
            ]);
        }
        // ✅ else → only yesterday data
        else {
            $query->whereDate('created_at', $yesterday);
        }

        $salesaudas = $query->paginate(500);

        return view('billing.recentEntry', compact('salesaudas'));
    }

    public function sortRecentSaudaEntry(Request $request)
    {
        $yesterday = Carbon::yesterday()->toDateString();

        $query = SaleBookSauda::query()
            ->join('sale_books', 'sale_book_saudas.sale_book_id', '=', 'sale_books.id')
            ->join('parties', 'sale_books.party_id', '=', 'parties.id')
            ->where('sale_book_saudas.status', 1);

        // date filter: from selected date to yesterday
        if ($request->filled('fromDate')) {
            $query->whereBetween('sale_book_saudas.created_at', [
                Carbon::parse($request->fromDate)->startOfDay(),
                Carbon::parse($yesterday)->endOfDay()
            ]);
        } else {
            $query->whereDate('sale_book_saudas.created_at', $yesterday);
        }

        // ✅ ranking order
        $query->orderBy('sale_book_saudas.dispatch_date', 'asc')
            ->orderBy('sale_books.trade_type', 'asc')
            ->orderBy('sale_books.division', 'asc')
            ->orderBy('parties.name', 'asc');

        // very important: select sauda columns so model still works
        $salesaudas = $query->select('sale_book_saudas.*')->paginate(500);

        return view('billing.recentEntrySort', compact('salesaudas'));
    }


    public function old_sortRecentSaudaEntry(Request $request)
    {
        $yesterday = Carbon::yesterday()->toDateString();

        $query = SaleBookSauda::where('status', 1)
            ->orderBy('dispatch_date', 'asc');

        // ✅ if filter date is given → from that date to yesterday
        if ($request->filled('fromDate')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->fromDate)->startOfDay(),
                Carbon::parse($yesterday)->endOfDay()
            ]);
        }
        // ✅ else → only yesterday data
        else {
            $query->whereDate('created_at', $yesterday);
        }

        $salesaudas = $query->paginate(100);

        return view('billing.recentEntrySort', compact('salesaudas'));
    }



//-------------------------------------------------------------------------------------------------------



//-------------------------------------------------------------------------------------------------------


}
