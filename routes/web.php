<?php

use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\BpdProductController;
use App\Http\Controllers\DispatchController;
use App\Http\Controllers\FinolexDispatchController;
use App\Http\Controllers\FinolexProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocalDispatchController;
use App\Http\Controllers\MpSaleBookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PartyController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\PoController;
use App\Http\Controllers\PrimaryController;
use App\Http\Controllers\PrimaryTmtController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleBookController;
use App\Http\Controllers\Sauda\DispatchOrderController;
use App\Http\Controllers\Sauda\ReportsController;
use App\Http\Controllers\Sauda\TmtAdvancePaymentController;
use App\Http\Controllers\Sauda\TmtBillController;
use App\Http\Controllers\Sauda\TmtPartyOrderController;
use App\Http\Controllers\Sauda\TmtVendorOrderController;
use App\Http\Controllers\SikaDispatchController;
use App\Http\Controllers\SikaProductsController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;














// Define routes that do not require authentication
//Route::get('/', function () {
//   return view('welcome');
//});

Route::get('/', function () {
    return view('auth.login');
});



Auth::routes();

//Route::get('/migrate', function () {
//    Artisan::call('migrate');
//    Artisan::call('optimize');
//    return 'Migrations ran and database optimized successfully!';
//
//});

Route::get('/migrate', function () {
    Artisan::call('migrate');
    Artisan::call('optimize');
    Artisan::call('cache:clear'); // Clear application cache Artisan::call('route:clear'); // Clear route cache
    Artisan::call('config:clear'); // Clear config cache
    Artisan::call('view:clear'); // Clear view cache
    return 'Migrations ran and database optimized successfully!';
});

Route::get('/optimize', function () {
    Artisan::call('optimize:clear');   // clear old caches

    Artisan::call('config:cache');     // cache config
    Artisan::call('route:cache');      // cache routes
    Artisan::call('view:cache');       // cache views
    Artisan::call('optimize');         // optimize framework


    return 'Optimize clear successfully!';
});

Route::get('/optimizeApp', function () {
    Artisan::call('optimize:clear');   // clear old caches

    Artisan::call('config:cache');     // cache config
    Artisan::call('route:cache');      // cache routes
    Artisan::call('view:cache');       // cache views
    Artisan::call('optimize');         // optimize framework


    return "Application optimized and caches rebuilt successfully!";
});

// Define routes that require authentication within a route group
Route::middleware(['auth'])->group(function () {
    // Define routes for authenticated users only

    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'index'])->name('home');


    //For Creating, Updating, Deleting -> Parties
    Route::get('/party', [PartyController::class, 'index'])->name('party.index');
    Route::get('/party/create', [PartyController::class, 'create'])->name('party.create');
    Route::post('/party', [PartyController::class, 'store'])->name('party.store');
    Route::get('/party/{party}/edit', [PartyController::class, 'edit'])->name('party.edit');
    Route::put('/party/{party}', [PartyController::class, 'update'])->name('party.update');
    Route::get('/search-parties', [PartyController::class, 'searchParties'])->name('search.parties');

    //For Creating, Updating, Deleting -> Plants
    Route::get('/plant', [PlantController::class, 'index'])->name('plant.index');
    Route::get('/plant/create', [PlantController::class, 'create'])->name('plant.create');
    Route::post('/plant', [PlantController::class, 'store'])->name('plant.store');
    Route::post('/brand', [PlantController::class, 'brand_store'])->name('brand.store');
    Route::get('/plant/{plant}/edit', [PlantController::class, 'edit'])->name('plant.edit');
    Route::get('/plant/{id}/brands', [PlantController::class, 'brands'])->name('plant.brands');
    Route::get('/plant/{brand}/edit_brand', [PlantController::class, 'edit_brand'])->name('plant.edit_brand');
    Route::put('/plant/{plant}', [PlantController::class, 'update'])->name('plant.update');
    Route::put('/plant_brand/{brand}', [PlantController::class, 'update_brand'])->name('plant_brand.update_brand');
    Route::put('/plant/{plant}/toggle-status', [PlantController::class, 'toggleStatus'])->name('plant.toggle-status');
    Route::put('/brand/{brand}/toggle-status', [PlantController::class, 'toggleBrandStatus'])->name('brand.toggle-status');

    //For Creating, Updating, Deleting -> Sika Products
    Route::get('/sikap', [SikaProductsController::class, 'index'])->name('sikap.index');
    Route::get('/sikap/create', [SikaProductsController::class, 'create'])->name('sikap.create');
    Route::post('/sikap', [SikaProductsController::class, 'store'])->name('sikap.store');
    Route::get('/sikap/{sikap}/edit', [SikaProductsController::class, 'edit'])->name('sikap.edit');
    Route::put('/sikap/{sikap}', [SikaProductsController::class, 'update'])->name('sikap.update');


    //For Creating, Updating, Deleting -> BPD Products
    Route::get('/bpd_products', [BpdProductController::class, 'index'])->name('bpd.index');
    Route::get('/bpd_products/create', [BpdProductController::class, 'create'])->name('bpd.create');
    Route::post('/bpd_products', [BpdProductController::class, 'store'])->name('bpd.store');
    Route::get('/bpd_products/{bpd_products}/edit', [BpdProductController::class, 'edit'])->name('bpd.edit');
    Route::put('/bpd_products/{bpd_products}', [BpdProductController::class, 'update'])->name('bpd.update');



    //For Creating, Updating, Deleting -> TMT Dispatch Orders
    Route::get('/dispatch', [DispatchController::class, 'index'])->name('dispatch.index');
    Route::get('/dispatch/create', [DispatchController::class, 'create'])->name('dispatch.create');
    Route::post('/dispatch', [DispatchController::class, 'store'])->name('dispatch.store');
    Route::get('/dispatch/{dispatch}/edit', [DispatchController::class, 'edit'])->name('dispatch.edit');
    Route::put('/dispatch/{dispatch}', [DispatchController::class, 'update'])->name('dispatch.update');
    Route::get('/dispatch/view/{dispatch}', [DispatchController::class, 'viewdo'])->name('dispatch.viewdo');
    Route::get('/dispatch/print/{dispatch}', [DispatchController::class, 'printdo'])->name('dispatch.printdo');
    Route::patch('/dispatch/{id}/approve', [DispatchController::class, 'approve'])->name('dispatch.approve');
    Route::patch('/dispatch/{id}/close', [DispatchController::class, 'close'])->name('dispatch.close');
    Route::patch('/dispatch/{id}/cancel', [DispatchController::class, 'cancel'])->name('dispatch.cancel');
    Route::get('/dispatch/status/{status}', [DispatchController::class, 'statusView'])->name('dispatch.statusView');
    Route::post('/dispatch/{dispatch}/addBill', [DispatchController::class, 'addBill'])->name('dispatch.addBill');
    Route::put('/dispatch/updateBill/{bill_id}', [DispatchController::class, 'updateBill'])->name('dispatch.updateBill');

    //For Creating, Updating, Deleting -> sika Dispatch Orders
    Route::get('/sikadispatch', [SikaDispatchController::class, 'index'])->name('sikadispatch.index');
    Route::get('/sikadispatch/create', [SikaDispatchController::class, 'create'])->name('sikadispatch.create');
    Route::post('/sikadispatch', [SikaDispatchController::class, 'store'])->name('sikadispatch.store');
    Route::get('/sikadispatch/{dispatch}/edit', [SikaDispatchController::class, 'edit'])->name('sikadispatch.edit');
    Route::put('/sikadispatch/{dispatch}', [SikaDispatchController::class, 'update'])->name('sikadispatch.update');
    Route::get('/sikadispatch/view/{dispatch}', [SikaDispatchController::class, 'viewdo'])->name('sikadispatch.viewdo');
    Route::get('/sikadispatch/print/{dispatch}', [SikaDispatchController::class, 'printdo'])->name('sikadispatch.printdo');
    Route::patch('/sikadispatch/{id}/approve', [SikaDispatchController::class, 'approve'])->name('sikadispatch.approve');
    Route::patch('/sikadispatch/{id}/close', [SikaDispatchController::class, 'close'])->name('sikadispatch.close');
    Route::patch('/sikadispatch/{id}/cancel', [SikaDispatchController::class, 'cancel'])->name('sikadispatch.cancel');
    Route::get('/sikadispatch/brand/{status}', [SikaDispatchController::class, 'statusView'])->name('sikadispatch.statusView');
    Route::post('/sikadispatch/{dispatch}/addBill', [SikaDispatchController::class, 'addBill'])->name('sikadispatch.addBill');
    Route::put('/sikadispatch/updateBill/{bill_id}', [SikaDispatchController::class, 'updateBill'])->name('sikadispatch.updateBill');

    //--- Sika PO

    Route::get('/po', [PoController::class, 'index'])->name('po.index');
    Route::get('/po/create', [PoController::class, 'create'])->name('po.create');
    Route::post('/po', [PoController::class, 'store'])->name('po.store');
    Route::get('/po/{dispatch}/edit', [PoController::class, 'edit'])->name('po.edit');
    Route::put('/po/{dispatch}', [PoController::class, 'update'])->name('po.update');
    Route::get('/po/view/{dispatch}', [PoController::class, 'viewdo'])->name('po.viewdo');
    Route::get('/po/print/{dispatch}', [PoController::class, 'printdo'])->name('po.printdo');
    Route::patch('/po/{id}/approve', [PoController::class, 'approve'])->name('po.approve');
    Route::patch('/po/{id}/close', [PoController::class, 'close'])->name('po.close');
    Route::patch('/po/{id}/cancel', [PoController::class, 'cancel'])->name('po.cancel');
    Route::get('/po/brand/{status}', [PoController::class, 'statusView'])->name('po.statusView');
    Route::post('/po/{dispatch}/addBill', [PoController::class, 'addBill'])->name('po.addBill');
    Route::put('/po/updateBill/{bill_id}', [PoController::class, 'updateBill'])->name('po.updateBill');

    //For Creating, Updating, Deleting -> TMT Dispatch Orders
    Route::get('/ldispatch', [LocalDispatchController::class, 'index'])->name('ldispatch.index');
    Route::get('/ldispatch/create', [LocalDispatchController::class, 'create'])->name('ldispatch.create');
    Route::post('/ldispatch', [LocalDispatchController::class, 'store'])->name('ldispatch.store');
    Route::get('/ldispatch/{dispatch}/edit', [LocalDispatchController::class, 'edit'])->name('ldispatch.edit');
    Route::put('/ldispatch/{dispatch}', [LocalDispatchController::class, 'update'])->name('ldispatch.update');
    Route::get('/ldispatch/view/{dispatch}', [LocalDispatchController::class, 'viewdo'])->name('ldispatch.viewdo');
    Route::get('/ldispatch/print/{dispatch}', [LocalDispatchController::class, 'printdo'])->name('ldispatch.printdo');
    Route::patch('/ldispatch/{id}/approve', [LocalDispatchController::class, 'approve'])->name('ldispatch.approve');
    Route::patch('/ldispatch/{id}/close', [LocalDispatchController::class, 'close'])->name('ldispatch.close');
    Route::patch('/ldispatch/{id}/cancel', [LocalDispatchController::class, 'cancel'])->name('ldispatch.cancel');
    Route::get('/ldispatch/status/{status}', [LocalDispatchController::class, 'statusView'])->name('ldispatch.statusView');
    Route::get('/ldispatch/viewtext/{dispatch}', [LocalDispatchController::class, 'viewtextdo'])->name('ldispatch.viewtextdo');
    Route::post('/ldispatch/{dispatch}/addBill', [LocalDispatchController::class, 'addBill'])->name('ldispatch.addBill');
    Route::put('/ldispatch/updateBill/{bill_id}', [LocalDispatchController::class, 'updateBill'])->name('ldispatch.updateBill');

    //For Creating, Updating, Deleting -> Sale sauda
    Route::get('/sale_book/{party_id?}', [SaleBookController::class, 'index'])->name('salebook.index');
    Route::get('/sale_book/create/{party_id?}', [SaleBookController::class, 'create'])->name('salebook.create');
    Route::post('/sale_book', [SaleBookController::class, 'store'])->name('salebook.store');
    Route::get('/salebook/{salebook}/edit', [SaleBookController::class, 'edit'])->name('salebook.edit');
    Route::put('/salebook/{salebook}', [SaleBookController::class, 'update'])->name('salebook.update');
    Route::delete('/salebook/{salebook}', [SaleBookController::class, 'destroy'])->name('salebook.destroy');
    Route::get('/csale_book', [SaleBookController::class, 'completed'])->name('salebook.completed');
    Route::put('/salebook/{salebook}/toggle-status/{status}', [SaleBookController::class, 'toggleStatus'])->name('salebook.toggle-status');
    //Route::put('/salebook/{salebook}/toggle-status', [SaleBookController::class, 'toggleStatus'])->name('salebook.toggle-status');

    //Raipur - 0,Raigarh - 1, Lodha - 2, Other - 3, Ge - 4, GK - 5, BW Nails - 6, PSheet - 7, NT Cement - 8, Rungta - 9, Putty - 10

    //Raipur - 0
    Route::get('/sale_book_raipur/{party_id?}', [SaleBookController::class, 'raipur_index'])->name('salebook.raipur_index');
    Route::get('/csale_book_raipur', [SaleBookController::class, 'raipur_completed'])->name('salebook.raipur_completed');
    Route::get('/dsale_book_raipur', [SaleBookController::class, 'raipur_deactivated'])->name('salebook.raipur_deactivated');

    //Raigarh - 1
    Route::get('/sale_book_raigarh/{party_id?}', [SaleBookController::class, 'raigarh_index'])->name('salebook.raigarh_index');
    Route::get('/csale_book_raigarh', [SaleBookController::class, 'raigarh_completed'])->name('salebook.raigarh_completed');
    Route::get('/dsale_book_raigarh', [SaleBookController::class, 'raigarh_deactivated'])->name('salebook.raigarh_deactivated');

    //Lodha - 2
    Route::get('/sale_book_lodha/{party_id?}', [SaleBookController::class, 'lodha_index'])->name('salebook.lodha_index');
    Route::get('/csale_book_lodha', [SaleBookController::class, 'lodha_completed'])->name('salebook.lodha_completed');
    Route::get('/dsale_book_lodha', [SaleBookController::class, 'lodha_deactivated'])->name('salebook.lodha_deactivated');

    //Other - 3
    Route::get('/sale_book_other/{party_id?}', [SaleBookController::class, 'other_index'])->name('salebook.other_index');
    Route::get('/csale_book_other', [SaleBookController::class, 'other_completed'])->name('salebook.other_completed');
    Route::get('/dsale_book_other', [SaleBookController::class, 'other_deactivated'])->name('salebook.other_deactivated');

    //Gyanesh - 4
    Route::get('/sale_book_gyanesh/{party_id?}', [SaleBookController::class, 'gyanesh_index'])->name('salebook.gyanesh_index');
    Route::get('/csale_book_gyanesh', [SaleBookController::class, 'gyanesh_completed'])->name('salebook.gyanesh_completed');
    Route::get('/dsale_book_gyanesh', [SaleBookController::class, 'gyanesh_deactivated'])->name('salebook.gyanesh_deactivated');

    //GK - 5
    Route::get('/sale_book_gk/{party_id?}', [SaleBookController::class, 'gk_index'])->name('salebook.gk_index');
    Route::get('/csale_book_gk', [SaleBookController::class, 'gk_completed'])->name('salebook.gk_completed');
    Route::get('/dsale_book_gk', [SaleBookController::class, 'gk_deactivated'])->name('salebook.gk_deactivated');

    //BW Nails - 6
    Route::get('/sale_book_bw-nails/{party_id?}', [SaleBookController::class, 'group_index'])->name('salebook.group_index');
    Route::get('/csale_book_bw-nails', [SaleBookController::class, 'group_completed'])->name('salebook.group_completed');
    Route::get('/dsale_book_bw-nails', [SaleBookController::class, 'group_deactivated'])->name('salebook.group_deactivated');

    //PSheet - 7
    Route::get('/sale_book_profile-sheet/{party_id?}', [SaleBookController::class, 'psheet_index'])->name('salebook.psheet_index');
    Route::get('/csale_book_profile-sheet', [SaleBookController::class, 'psheet_completed'])->name('salebook.psheet_completed');
    Route::get('/dsale_book_profile-sheet', [SaleBookController::class, 'psheet_deactivated'])->name('salebook.psheet_deactivated');

    //NT Cement - 8
    Route::get('/sale_book_non-trade_cement/{party_id?}', [SaleBookController::class, 'ntcement_index'])->name('salebook.ntcement_index');
    Route::get('/csale_book_non-trade_cement', [SaleBookController::class, 'ntcement_completed'])->name('salebook.ntcement_completed');
    Route::get('/dsale_book_non-trade_cement', [SaleBookController::class, 'ntcement_deactivated'])->name('salebook.ntcement_deactivated');

    //Rungta - 9
    Route::get('/sale_book_rungta/{party_id?}', [SaleBookController::class, 'rungta_index'])->name('salebook.rungta_index');
    Route::get('/csale_book_rungta', [SaleBookController::class, 'rungta_completed'])->name('salebook.rungta_completed');
    Route::get('/dsale_book_rungta', [SaleBookController::class, 'rungta_deactivated'])->name('salebook.rungta_deactivated');

    //Putty - 10
    Route::get('/sale_book_putty/{party_id?}', [SaleBookController::class, 'putty_index'])->name('salebook.putty_index');
    Route::get('/csale_book_putty', [SaleBookController::class, 'putty_completed'])->name('salebook.putty_completed');
    Route::get('/dsale_book_putty', [SaleBookController::class, 'putty_deactivated'])->name('salebook.putty_deactivated');

    //Rungta - 11
    Route::get('/sale_book_smc/{party_id?}', [SaleBookController::class, 'smc_index'])->name('salebook.smc_index');
    Route::get('/csale_book_smc', [SaleBookController::class, 'smc_completed'])->name('salebook.smc_completed');
    Route::get('/dsale_book_smc', [SaleBookController::class, 'smc_deactivated'])->name('salebook.smc_deactivated');

    //For Creating, Updating, Deleting -> Purchase Sauda
    Route::get('/purchase/{plant_id?}', [PurchaseController::class, 'index'])->name('purchase.index');
    Route::post('/purchase', [PurchaseController::class, 'store'])->name('purchase.store');
    Route::put('/purchase/{purchase}/toggle-status/{status}', [PurchaseController::class, 'toggleStatus'])->name('purchase.toggle-status');
    //Route::put('/purchase/{purchase}/toggle-status', [PurchaseController::class, 'toggleStatus'])->name('purchase.toggle-status');


    Route::get('/purchase/{purchase}/edit', [PurchaseController::class, 'edit'])->name('purchase.edit');
    Route::put('/purchase/{purchase}', [PurchaseController::class, 'update'])->name('purchase.update');
    Route::delete('/purchase/{purchase}', [PurchaseController::class, 'destroy'])->name('purchase.destroy');
    Route::get('/purchase/create/{plant_id?}', [PurchaseController::class, 'create'])->name('purchase.create');

    Route::get('/purchase_raipur/{plant_id?}', [PurchaseController::class, 'raipur_index'])->name('purchase.raipur_index');
    Route::get('/cpurchase_raipur/{plant_id?}', [PurchaseController::class, 'raipur_completed'])->name('purchase.raipur_completed');
    Route::get('/dpurchase_raipur/{plant_id?}', [PurchaseController::class, 'raipur_deactivated'])->name('purchase.raipur_deactivated');


    Route::get('/purchase_raigarh/{plant_id?}', [PurchaseController::class, 'raigarh_index'])->name('purchase.raigarh_index');
    Route::get('/cpurchase_raigarh/{plant_id?}', [PurchaseController::class, 'raigarh_completed'])->name('purchase.raigarh_completed');
    Route::get('/dpurchase_raigarh/{plant_id?}', [PurchaseController::class, 'raigarh_deactivated'])->name('purchase.raigarh_deactivated');

    Route::get('/purchase_lodha/{plant_id?}', [PurchaseController::class, 'lodha_index'])->name('purchase.lodha_index');
    Route::get('/cpurchase_lodha/{plant_id?}', [PurchaseController::class, 'lodha_completed'])->name('purchase.lodha_completed');
    Route::get('/dpurchase_lodha/{plant_id?}', [PurchaseController::class, 'lodha_deactivated'])->name('purchase.lodha_deactivated');

    Route::get('/purchase_other/{plant_id?}', [PurchaseController::class, 'other_index'])->name('purchase.other_index');
    Route::get('/cpurchase_other/{plant_id?}', [PurchaseController::class, 'other_completed'])->name('purchase.other_completed');
    Route::get('/dpurchase_other/{plant_id?}', [PurchaseController::class, 'other_deactivated'])->name('purchase.other_deactivated');

    Route::get('/purchase_gyanesh/{plant_id?}', [PurchaseController::class, 'gyanesh_index'])->name('purchase.gyanesh_index');
    Route::get('/cpurchase_gyanesh/{plant_id?}', [PurchaseController::class, 'gyanesh_completed'])->name('purchase.gyanesh_completed');
    Route::get('/dpurchase_gyanesh/{plant_id?}', [PurchaseController::class, 'gyanesh_deactivated'])->name('purchase.gyanesh_deactivated');


    Route::get('/purchase_gk/{plant_id?}', [PurchaseController::class, 'gk_index'])->name('purchase.gk_index');
    Route::get('/cpurchase_gk/{plant_id?}', [PurchaseController::class, 'gk_completed'])->name('purchase.gk_completed');
    Route::get('/dpurchase_gk/{plant_id?}', [PurchaseController::class, 'gk_deactivated'])->name('purchase.gk_deactivated');


    Route::get('/purchase_bw-nails/{plant_id?}', [PurchaseController::class, 'group_index'])->name('purchase.group_index');
    Route::get('/cpurchase_bw-nails/{plant_id?}', [PurchaseController::class, 'group_completed'])->name('purchase.group_completed');
    Route::get('/dpurchase_bw-nails/{plant_id?}', [PurchaseController::class, 'group_deactivated'])->name('purchase.group_deactivated');


    Route::get('/purchase_profile-sheet/{plant_id?}', [PurchaseController::class, 'psheet_index'])->name('purchase.psheet_index');
    Route::get('/cpurchase_profile-sheet/{plant_id?}', [PurchaseController::class, 'psheet_completed'])->name('purchase.psheet_completed');
    Route::get('/dpurchase_profile-sheet/{plant_id?}', [PurchaseController::class, 'psheet_deactivated'])->name('purchase.psheet_deactivated');


    Route::get('/purchase_non-trade_cement/{plant_id?}', [PurchaseController::class, 'ntcement_index'])->name('purchase.ntcement_index');
    Route::get('/cpurchase_non-trade_cement/{plant_id?}', [PurchaseController::class, 'ntcement_completed'])->name('purchase.ntcement_completed');
    Route::get('/dpurchase_non-trade_cement/{plant_id?}', [PurchaseController::class, 'ntcement_deactivated'])->name('purchase.ntcement_deactivated');


    Route::get('/purchase_rungta/{plant_id?}', [PurchaseController::class, 'rungta_index'])->name('purchase.rungta_index');
    Route::get('/cpurchase_rungta/{plant_id?}', [PurchaseController::class, 'rungta_completed'])->name('purchase.rungta_completed');
    Route::get('/dpurchase_rungta/{plant_id?}', [PurchaseController::class, 'rungta_deactivated'])->name('purchase.rungta_deactivated');


    Route::get('/purchase_putty/{plant_id?}', [PurchaseController::class, 'putty_index'])->name('purchase.putty_index');
    Route::get('/cpurchase_putty/{plant_id?}', [PurchaseController::class, 'putty_completed'])->name('purchase.putty_completed');
    Route::get('/dpurchase_putty/{plant_id?}', [PurchaseController::class, 'putty_deactivated'])->name('purchase.putty_deactivated');

    Route::get('/purchase_smc/{plant_id?}', [PurchaseController::class, 'smc_index'])->name('purchase.smc_index');
    Route::get('/cpurchase_smc/{plant_id?}', [PurchaseController::class, 'smc_completed'])->name('purchase.smc_completed');
    Route::get('/dpurchase_smc/{plant_id?}', [PurchaseController::class, 'smc_deactivated'])->name('purchase.smc_deactivated');

    //For Creating, Updating, Deleting -> Sale sauda
    Route::get('/salebook/selectpurchase/{sale_book_id?}', [SaleBookController::class, 'selectpurchase'])->name('salebook.selectpurchase');
    Route::get('/salebook/createsauda/{purchase_id}/{salebook_id}', [SaleBookController::class, 'createsauda'])->name('salebook.createsauda');
    Route::post('/storesauda', [SaleBookController::class, 'storesauda'])->name('salebook.storesauda');
    Route::get('/sauda_book', [SaleBookController::class, 'sauda_book'])->name('salebook.sauda_book');
    Route::get('/sauda_book/{sauda_book}/edit', [SaleBookController::class, 'edit_sauda_book'])->name('salebook.edit_sauda_book');
    Route::put('/sauda_book/{sauda_book}', [SaleBookController::class, 'update_sauda_book'])->name('salebook.update_sauda_book');
    Route::put('/sauda_book/{sauda_book}/toggle-status', [SaleBookController::class, 'toggleStatusSaudaBook'])->name('sauda_book.toggleStatusSaudaBook');
    Route::delete('/sauda_book/{sauda_book}', [SaleBookController::class, 'destroySaudaBook'])->name('sauda_book.destroySaudaBook');


    //For Creating, Updating, Deleting -> Billing -----------------------------------


    Route::get('/recent_sauda_entry/{fromDate?}', [BillingController::class, 'recentSaudaEntry'])->name('recent_sauda_entry');
    Route::get('/sortRecentSaudaEntry/{fromDate?}', [BillingController::class, 'sortRecentSaudaEntry'])->name('sortRecentSaudaEntry');

    //Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::get('/report/billing/{id?}', [BillingController::class, 'index'])->name('billing.index');
    Route::get('/report/billing_month', [BillingController::class, 'index_previous'])->name('billing.index_previous');
    Route::get('/report/billing_ubs/{id?}', [BillingController::class, 'index_ubs'])->name('billing.index_ubs');
    Route::get('/report/billing_ubs_month', [BillingController::class, 'index_previous_ubs'])->name('billing.index_previous_ubs');
    Route::get('/report/payment/{id?}', [BillingController::class, 'payment'])->name('billing.payment');
    Route::get('/report/recovery/{id?}', [BillingController::class, 'recovery'])->name('billing.recovery');
    Route::patch('/report/confirm_status/{saleBookSauda}', [BillingController::class, 'confirm_status'])->name('billing.confirm_status');
    Route::patch('/report/payment_status/{saleBookSauda}', [BillingController::class, 'payment_status'])->name('billing.payment_status');
    Route::patch('/report/recovery_status/{saleBookSauda}', [BillingController::class, 'recovery_status'])->name('billing.recovery_status');
    Route::post('/report/store_payment_check', [BillingController::class, 'storePaymentCheck'])->name('billing.store_payment_check');
    Route::post('/report/store_sale_check', [BillingController::class, 'storeSaleCheck'])->name('billing.store_sale_check');
    Route::get('/report/pending/', [BillingController::class, 'pending'])->name('billing.pending');
    Route::get('/report/plant_pending/', [BillingController::class, 'plant_pending'])->name('billing.plant_pending');
    Route::get('/report/division_report', [BillingController::class, 'division_report'])->name('billing.division_report');
    //Route::get('/report/brand_report', [BillingController::class, 'brand_report'])->name('billing.brand_report');
    Route::get('/report/brand_report', [BillingController::class, 'brand_report'])->name('billing.brand_report');
    Route::get('/report/billing/add_date/{id}', [BillingController::class, 'add_date'])->name('billing.add_date');
    Route::post('/report/billing/date_store', [BillingController::class, 'date_store'])->name('billing.date_store');





    //View Routs
    Route::get('/primary_salebook/{party_id?}', [PrimaryController::class, 'primary_salebook_index'])->name('salebook.primary_index');
    Route::get('/cprimary_salebook', [PrimaryController::class, 'primary_salebook_completed'])->name('salebook.primary_completed');
    Route::get('/dprimary_salebook', [PrimaryController::class, 'primary_salebook_deactivated'])->name('salebook.primary_deactivated');
    Route::get('/primary_report', [PrimaryController::class, 'primary_salebook_report'])->name('salebook.primary_report');



    //MP Sauda Book
    Route::get('/mp_sale_book/{party_id?}', [MpSaleBookController::class, 'index'])->name('mpsalebook.index');


    //Order TMT
    Route::get('/order/tmt', [OrderController::class, 'tmt'])->name('order.tmt');
    Route::get('/order/tmt/create', [OrderController::class, 'createtmt'])->name('order.tmt.create');

    //Oder Sika
    Route::get('/order/sika', [OrderController::class, 'sika'])->name('order.sika');


    //For Creating, Updating, Deleting -> Primary Sauda Book
    Route::get('/primary_party', [PrimaryController::class, 'party'])->name('salebook.primary.party');
    Route::get('/primary_salebook/create/{party_id?}', [PrimaryController::class, 'create'])->name('salebook.primary.create');
    Route::post('/primary_salebook', [PrimaryController::class, 'store'])->name('salebook.primary.store');
    Route::get('/primary_salebook/{PrimarySaleBook}/edit', [PrimaryController::class, 'edit'])->name('salebook.primary.edit');
    Route::put('/primary_salebook/{PrimarySaleBook}', [PrimaryController::class, 'update'])->name('salebook.primary.update');
    Route::get('/primary_salebook/createsale/{PrimarySaleBook_id?}', [PrimaryController::class, 'createSale'])->name('salebook.primary.createsale');
    Route::post('/primary_salebook_createsale', [PrimaryController::class, 'createstore'])->name('salebook.primary.createsale.store');
    //Route::put('/primary_salebook/{saleook}/toggle-status/{status}', [PrimaryController::class, 'toggleStatus'])->name('salebook.primary.toggle-status');
    Route::put('/primary_salebook/{primarySaleBook}/toggle-status/{status}', [PrimaryController::class, 'toggleStatus'])->name('salebook.primary.toggle-status');
    Route::delete('/primary_salebook/{primarySaleBook}', [PrimaryController::class, 'destroy'])->name('salebook.primary.destroy');
    Route::delete('/primary_salebook_sauda/{primarySauda}', [PrimaryController::class, 'destroyPrimarySauda'])->name('primary.destroyPrimarySauda');



//-------------------------------------------- Primary TMT Routes ------------------------------------------------//

    //For Index Routes------------------->
    Route::get('/primary_tmt_order/{party_id?}', [PrimaryTmtController::class, 'primary_tmt_index'])->name('primary_tmt.index');

    //For Other Routes ------------------>
    Route::get('/completed_primary_tmt_order/{plant_id?}', [PrimaryTmtController::class, 'primary_tmt_completed'])->name('primary_tmt.completed');
    Route::get('/deactivated_primary_tmt_order/{plant_id?}', [PrimaryTmtController::class, 'primary_tmt_deactivated'])->name('primary_tmt.deactivated');
    Route::get('/primary_tmt_party', [PrimaryTmtController::class, 'party'])->name('primary_tmt.party');

    //For Order Routes ------------------>
    Route::get('/primary_tmt_order/create/{party_id?}', [PrimaryTmtController::class, 'order_create'])->name('primary_tmt_order.create');
    Route::post('/primary_tmt_order', [PrimaryTmtController::class, 'order_store'])->name('primary_tmt.order_store');
    Route::get('/primary_tmt_order/{PrimaryTmtOrder}/edit', [PrimaryTmtController::class, 'order_edit'])->name('primary_tmt.order.edit');
    Route::put('/primary_tmt_order/{PrimaryTmtOrder}', [PrimaryTmtController::class, 'order_update'])->name('primary_tmt.order.update');
    Route::delete('/primary_tmt_order/{PrimaryTmtOrder}', [PrimaryTmtController::class, 'order_destroy'])->name('primary_tmt.order.destroy');
    Route::put('/primary_tmt_order/{primaryTmtOrder}/toggle-status/{status}', [PrimaryTmtController::class, 'toggleStatus'])->name('primary_tmt.order.toggle-status');


    //For Sale Routes ------------------>
    Route::get('/primary_tmt_sales/{party_id?}', [PrimaryTmtController::class, 'primary_tmt_sale_index'])->name('primary_tmt.sale_index');
    Route::get('/primary_tmt_order/createsale/{PrimaryTmtOrder_id?}', [PrimaryTmtController::class, 'create_sale'])->name('primary_tmt.create_sale');
    Route::post('/primary_tmt_sale', [PrimaryTmtController::class, 'sale_store'])->name('primary_tmt.sale_store');
    Route::get('/primary_tmt_sale/{PrimaryTmtSale}/edit', [PrimaryTmtController::class, 'sale_edit'])->name('primary_tmt.sale_edit');
    Route::put('/primary_tmt_sale/{PrimaryTmtSale}', [PrimaryTmtController::class, 'sale_update'])->name('primary_tmt.sale_update');
    Route::delete('/primary_tmt_sale/{PrimaryTmtSale}', [PrimaryTmtController::class, 'sale_destroy'])->name('primary_tmt.sale_destroy');

    //For DO Routes ------------------>
    Route::get('/primary_tmt_dos/{party_id?}', [PrimaryTmtController::class, 'primary_tmt_do_index'])->name('primary_tmt.do_index');
    Route::get('/primary_tmt_do/{sale_id}', [PrimaryTmtController::class, 'viewdo'])->name('primary_tmt.viewdo');


    //For Bill Routes ------------------>
    Route::get('/primary_tmt_bills/{party_id?}', [PrimaryTmtController::class, 'primary_tmt_bill_index'])->name('primary_tmt.bill_index');
    Route::get('/primary_tmt_sales_billLeft/{party_id?}', [PrimaryTmtController::class, 'sale_bill_left'])->name('primary_tmt.sale_bill_left');
    Route::get('/primary_tmt_sale/createbill/{sale_id}', [PrimaryTmtController::class, 'create_bill'])->name('primary_tmt.create_bill');
    Route::post('/primary_tmt_sale_bill', [PrimaryTmtController::class, 'store_bill'])->name('primary_tmt.store_bill');
    Route::get('/primary_tmt_sale_bill/{bill_id}/edit', [PrimaryTmtController::class, 'edit_bill'])->name('primary_tmt.edit_bill');
    Route::put('/primary_tmt_sale_bill/{bill_id}', [PrimaryTmtController::class, 'update_bill'])->name('primary_tmt.update_bill');
    Route::delete('/primary_tmt_sale_bill/{PrimaryTmtBill}', [PrimaryTmtController::class, 'bill_destroy'])->name('primary_tmt.bill_destroy');


//-------------------------------------------- Primary TMT Routes Ends------------------------------------------------//
//-------------------------------------------- FINOLEX Routes ------------------------------------------------//

    //For Creating, Updating, Deleting -> Finolex Products
    Route::get('/finolex_products', [FinolexProductController::class, 'index'])->name('finolex.index');
    Route::get('/finolex_products/create', [FinolexProductController::class, 'create'])->name('finolex.create');
    Route::post('/finolex_products', [FinolexProductController::class, 'store'])->name('finolex.store');
    Route::get('/finolex_products/{finolex_products}/edit', [FinolexProductController::class, 'edit'])->name('finolex.edit');
    Route::put('/finolex_products/{finolex_products}', [FinolexProductController::class, 'update'])->name('finolex.update');



    //For Creating, Updating, Deleting -> Finolex Dispatch Orders
    Route::get('/finolexdispatch', [FinolexDispatchController::class, 'index'])->name('finolexdispatch.index');
    Route::get('/finolexdispatch/create', [FinolexDispatchController::class, 'create'])->name('finolexdispatch.create');
    Route::post('/finolexdispatch', [FinolexDispatchController::class, 'store'])->name('finolexdispatch.store');
    Route::get('/finolexdispatch/{dispatch}/edit', [FinolexDispatchController::class, 'edit'])->name('finolexdispatch.edit');
    Route::put('/finolexdispatch/{dispatch}', [FinolexDispatchController::class, 'update'])->name('finolexdispatch.update');
    Route::get('/finolexdispatch/view/{dispatch}', [FinolexDispatchController::class, 'viewdo'])->name('finolexdispatch.viewdo');
    //Route::get('/finolexdispatch/print/{dispatch}', [FinolexDispatchController::class, 'printdo'])->name('finolexdispatch.printdo');
    //Route::patch('/finolexdispatch/{id}/approve', [FinolexDispatchController::class, 'approve'])->name('finolexdispatch.approve');
    //Route::patch('/finolexdispatch/{id}/close', [FinolexDispatchController::class, 'close'])->name('finolexdispatch.close');
    //Route::patch('/finolexdispatch/{id}/cancel', [FinolexDispatchController::class, 'cancel'])->name('finolexdispatch.cancel');
    //Route::get('/finolexdispatch/brand/{status}', [FinolexDispatchController::class, 'statusView'])->name('finolexdispatch.statusView');
    //Route::post('/finolexdispatch/{dispatch}/addBill', [FinolexDispatchController::class, 'addBill'])->name('finolexdispatch.addBill');
    //Route::put('/finolexdispatch/updateBill/{bill_id}', [FinolexDispatchController::class, 'updateBill'])->name('finolexdispatch.updateBill');

//-------------------------------------------- FINOLEX Routes ------------------------------------------------//

//-------------------------------------------- TMT Sauda Routes ------------------------------------------------//
    //For Creating, Updating, Deleting -> Party Orders
        Route::get('/party_order', [TmtPartyOrderController::class, 'index'])->name('party_order.index');
        Route::get('/party_order/dispatch/{id}', [TmtPartyOrderController::class, 'getDispatchData'])->name('party_order.dispatch');
        Route::get('/party_completed_order', [TmtPartyOrderController::class, 'completedIndex'])->name('party_order.completedIndex');
        Route::get('/party_deactivated_order', [TmtPartyOrderController::class, 'deactivatedIndex'])->name('party_order.deactivatedIndex');
        Route::get('/partyWiseOrder/{party_id?}', [TmtPartyOrderController::class, 'partyWiseOrder'])->name('partyWiseOrder');

        Route::get('/select/party', [TmtPartyOrderController::class, 'selectParty'])->name('party_order.selectParty');
        Route::get('/party_order/create/{party_id?}', [TmtPartyOrderController::class, 'create'])->name('party_order.create');
        Route::post('/party_order', [TmtPartyOrderController::class, 'store'])->name('party_order.store');
        Route::get('/party_order/{TmtPartyOrder}/edit', [TmtPartyOrderController::class, 'edit'])->name('party_order.edit');
        Route::put('/party_order/{TmtPartyOrder}', [TmtPartyOrderController::class, 'update'])->name('party_order.update');
        Route::delete('/party_order/{TmtPartyOrder}', [TmtPartyOrderController::class, 'destroy'])->name('party_order.destroy');
        Route::put('/party_order/{TmtPartyOrder}/toggle-status/{status}', [TmtPartyOrderController::class, 'toggleStatus'])->name('party_order.toggle-status');

        //For Division Wise Party Orders -- Raipur
        Route::get('/raipurPartyOrder', [TmtPartyOrderController::class, 'indexRaipur'])->name('raipurPartyOrder');
        Route::get('/raipurPartyCompletedOrder', [TmtPartyOrderController::class, 'completedRaipur'])->name('raipurPartyCompletedOrder');
        Route::get('/raipurPartyDeactivatedOrder', [TmtPartyOrderController::class, 'deactivatedRaipur'])->name('raipurPartyDeactivatedOrder');

        //For Division Wise Party Orders -- Raigarh
        Route::get('/raigarhPartyOrder', [TmtPartyOrderController::class, 'indexRaigarh'])->name('raigarhPartyOrder');
        Route::get('/raigarhPartyCompletedOrder', [TmtPartyOrderController::class, 'completedRaigarh'])->name('raigarhPartyCompletedOrder');
        Route::get('/raigarhPartyDeactivatedOrder', [TmtPartyOrderController::class, 'deactivatedRaigarh'])->name('raigarhPartyDeactivatedOrder');

        //For Division Wise Party Orders -- Rungta
        Route::get('/rungtaPartyOrder', [TmtPartyOrderController::class, 'indexRungta'])->name('rungtaPartyOrder');
        Route::get('/rungtaPartyCompletedOrder', [TmtPartyOrderController::class, 'completedRungta'])->name('rungtaPartyCompletedOrder');
        Route::get('/rungtaPartyDeactivatedOrder', [TmtPartyOrderController::class, 'deactivatedRungta'])->name('rungtaPartyDeactivatedOrder');

        //For Division Wise Party Orders -- GE
        Route::get('/gePartyOrder', [TmtPartyOrderController::class, 'indexGe'])->name('gePartyOrder');
        Route::get('/gePartyCompletedOrder', [TmtPartyOrderController::class, 'completedGe'])->name('gePartyCompletedOrder');
        Route::get('/gePartyDeactivatedOrder', [TmtPartyOrderController::class, 'deactivatedGe'])->name('gePartyDeactivatedOrder');

        //For Division Wise Party Orders -- Smc
        Route::get('/smcPartyOrder', [TmtPartyOrderController::class, 'indexSmc'])->name('smcPartyOrder');
        Route::get('/smcPartyCompletedOrder', [TmtPartyOrderController::class, 'completedSmc'])->name('smcPartyCompletedOrder');
        Route::get('/smcPartyDeactivatedOrder', [TmtPartyOrderController::class, 'deactivatedSmc'])->name('smcPartyDeactivatedOrder');

        //For Division Wise Party Orders -- Other
        Route::get('/otherPartyOrder', [TmtPartyOrderController::class, 'indexOther'])->name('otherPartyOrder');
        Route::get('/otherPartyCompletedOrder', [TmtPartyOrderController::class, 'completedOther'])->name('otherPartyCompletedOrder');
        Route::get('/otherPartyDeactivatedOrder', [TmtPartyOrderController::class, 'deactivatedOther'])->name('otherPartyDeactivatedOrder');

    //For Creating, Updating, Deleting -> Vendor's Orders
        //Active Routes
        Route::get('/vendorOrders', [TmtVendorOrderController::class, 'index'])->name('vendorOrder.index');
        Route::get('/raipurVendorOrders', [TmtVendorOrderController::class, 'raipurActiveOrders'])->name('raipurVendorOrders');
        Route::get('/raigarhVendorOrders', [TmtVendorOrderController::class, 'raigarhActiveOrders'])->name('raigarhVendorOrders');
        Route::get('/rungtaVendorOrders', [TmtVendorOrderController::class, 'rungtaActiveOrders'])->name('rungtaVendorOrders');
        Route::get('/geVendorOrders', [TmtVendorOrderController::class, 'geActiveOrders'])->name('geVendorOrders');
        Route::get('/smcVendorOrders', [TmtVendorOrderController::class, 'smcActiveOrders'])->name('smcVendorOrders');
        Route::get('/otherVendorOrders', [TmtVendorOrderController::class, 'otherActiveOrders'])->name('otherVendorOrders');


        //Other Routes
        Route::get('/vendor_completed_order', [TmtVendorOrderController::class, 'completedIndex'])->name('vendorOrder.completedIndex');
        Route::get('/vendor_deactivated_order', [TmtVendorOrderController::class, 'deactivatedIndex'])->name('vendorOrder.deactivatedIndex');
        Route::get('/plantWiseOrder/{plant_id?}', [TmtVendorOrderController::class, 'plantWiseOrder'])->name('plantWiseOrder');
        Route::get('/select/vendor', [TmtVendorOrderController::class, 'selectVendor'])->name('vendorOrder.selectVendor');
        Route::get('/vendorOrder/create/{party_id?}', [TmtVendorOrderController::class, 'create'])->name('vendorOrder.create');
        Route::post('/vendorOrders', [TmtVendorOrderController::class, 'store'])->name('vendorOrder.store');
        Route::get('/vendorOrder/{TmtVendorOrder}/edit', [TmtVendorOrderController::class, 'edit'])->name('vendorOrder.edit');
        Route::put('/vendorOrder/{TmtVendorOrder}', [TmtVendorOrderController::class, 'update'])->name('vendorOrder.update');
        Route::delete('/vendorOrder/{TmtVendorOrder}', [TmtVendorOrderController::class, 'destroy'])->name('vendorOrder.destroy');
        Route::put('/vendorOrder/{TmtVendorOrder}/toggle-status/{status}', [TmtVendorOrderController::class, 'toggleStatus'])->name('vendorOrder.toggle-status');

        //For Division Wise Other Routes
        //Route::get('/raipurVendorCompletedOrder', [TmtVendorOrderController::class, 'completedRaipur'])->name('raipurVendorCompletedOrder');
        //Route::get('/raipurVendorDeactivatedOrder', [TmtVendorOrderController::class, 'deactivatedRaipur'])->name('raipurVendorDeactivatedOrder');
        //Route::get('/raigarhVendorCompletedOrder', [TmtVendorOrderController::class, 'completedRaigarh'])->name('raigarhVendorCompletedOrder');
        //Route::get('/raigarhVendorDeactivatedOrder', [TmtVendorOrderController::class, 'deactivatedRaigarh'])->name('raigarhVendorDeactivatedOrder');
        //Route::get('/rungtaVendorCompletedOrder', [TmtVendorOrderController::class, 'completedRungta'])->name('rungtaVendorCompletedOrder');
        //Route::get('/rungtaVendorDeactivatedOrder', [TmtVendorOrderController::class, 'deactivatedRungta'])->name('rungtaVendorDeactivatedOrder');

    //For Creating, Updating, Deleting -> Sale's Orders
        //Route::get('/dispatchOrder/selectPurchase/{partyOrder_id?}', [DispatchOrderController::class, 'selectPurchase'])->name('dispatchOrder.selectPurchase');
        //Route::get('/dispatchOrder/formDetails/{vendorOrder}/{partyOrder}', [DispatchOrderController::class, 'dispatchOrderForm'])->name('dispatchOrder.dispatchOrderForm');
        Route::get('/dispatchOrder/formDetails/{partyOrder}', [DispatchOrderController::class, 'dispatchOrderForm'])->name('dispatchOrder.dispatchOrderForm');
        Route::post('/dispatchOrder', [DispatchOrderController::class, 'dispatch_store'])->name('dispatchOrder.store');
        Route::get('/dispatchOrder/{DispatchOrder}/edit', [DispatchOrderController::class, 'dispatch_edit'])->name('dispatchOrder.edit');
        Route::put('/dispatchOrder/{DispatchOrder}', [DispatchOrderController::class, 'dispatch_update'])->name('dispatchOrder.update');
        Route::delete('/dispatchOrder/{DispatchOrder}', [DispatchOrderController::class, 'dispatchOrder_destroy'])->name('dispatchOrder.destroy');
        Route::get('/doView/{dispatchOrder_id}', [DispatchOrderController::class, 'viewdo'])->name('dispatchBill.viewdo');
        Route::get('/dispatchOrder/changeVendor/{dispatchOrder}', [DispatchOrderController::class, 'changeVendor'])->name('dispatchOrder.changeVendor');
        Route::put('/dispatch/update-vendor/{dispatchOrder}/{vendorOrder}', [DispatchOrderController::class, 'updateVendor'])->name('dispatchOrder.updateVendor');


    //For Bill Routes ------------------>
        Route::get('/dispatchBill/selectPurchase/{dispatchOrder}', [DispatchOrderController::class, 'selectPurchase'])->name('dispatchOrder.selectPurchase');
        Route::get('/dispatchBill/createbill/{vendorOrder}/{dispatchOrder}', [TmtBillController::class, 'createDispatchBill'])->name('dispatchBill.create');
        Route::post('/dispatchBill', [TmtBillController::class, 'storeDispatchBill'])->name('dispatchBill.store');
        Route::get('/dispatchBill/{bill_id}/edit', [TmtBillController::class, 'editDispatchBill'])->name('dispatchBill.edit');
        Route::put('/dispatchBill/{bill_id}', [TmtBillController::class, 'updateDispatchBill'])->name('dispatchBill.update');
        Route::delete('/dispatchBill/{bill_id}', [TmtBillController::class, 'destroyDispatchBill'])->name('dispatchBill.destroy');

    //For Left Bill and Payments
        Route::get('/Pending/Dispatch-Bill', [TmtBillController::class, 'billPending'])->name('dispatchBill.pending');
        Route::get('/Pending/Dispatch-Payment', [TmtBillController::class, 'paymentPending'])->name('dispatchpayment.Pending');
        Route::put('/Pending/Dispatch-Payment/{id}', [TmtBillController::class, 'updatePayment'])->name('dispatchBill.updatePayment');


    //For Advance Payment Routes ------------------>
        Route::get('/payment', [TmtAdvancePaymentController::class, 'index'])->name('payments.index');
        Route::get('/payment/advance', [TmtAdvancePaymentController::class, 'advancePayment'])->name('payments.advancePayment');
        Route::post('/payment', [TmtAdvancePaymentController::class, 'store'])->name('payments.store');
        Route::put('/payment/{id}', [TmtAdvancePaymentController::class, 'update'])->name('payments.update');
        Route::delete('/payment/{id}', [TmtAdvancePaymentController::class, 'destroy'])->name('payments.destroy');


    //For Reports ------------------>
        Route::get('/report/partyOrderPending/', [ReportsController::class, 'partyOrderPending'])->name('report.partyOrderPending');
        Route::get('/report/vendorOrderPending/', [ReportsController::class, 'vendorOrderPending'])->name('report.vendorOrderPending');
        Route::get('/report/divisionWisePending', [ReportsController::class, 'divisionWisePending'])->name('report.divisionWisePending');

        //Route::get('/report/pending/', [BillingController::class, 'pending'])->name('billing.pending');
        //Route::get('/report/plant_pending/', [BillingController::class, 'plant_pending'])->name('billing.plant_pending');
        //Route::get('/report/division_report', [BillingController::class, 'division_report'])->name('billing.division_report');



//-------------------------------------------- TMT Sauda Routes Ends------------------------------------------------//

});
