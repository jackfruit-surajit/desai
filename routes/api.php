<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

    Route::post('login', ['uses' => 'Api\AuthController@login', 'as' => 'login']);
    Route::post('forgot-password', ['uses' => 'Api\AuthController@forgotPassword', 'as' => 'forgotPassword']);
    Route::post('logout', ['uses' => 'Api\AuthController@logout', 'as' => 'logout']);
    Route::get('admin-contact', ['uses' => 'Api\AuthController@adminContact', 'as' => 'admin-contact']);

    Route::post('check-break-status', ['uses' => 'Api\DriverApiController@checkBreakStatus', 'as' => 'check-break-status']);

    

Route::prefix('driver')->group(function() {
    Route::post('punch-in', ['uses' => 'Api\DriverApiController@driverPunchIn', 'as' => 'punch-in']);
    Route::post('punch-out', ['uses' => 'Api\DriverApiController@driverPunchOut', 'as' => 'punch-out']);
    Route::post('break', ['uses' => 'Api\DriverApiController@driverBreak', 'as' => 'break']);
    Route::post('break-end', ['uses' => 'Api\DriverApiController@driverBreakEnd', 'as' => 'break-end']);

    Route::post('routes', ['uses' => 'Api\DriverApiController@driverRoute', 'as' => 'routes']);
    Route::post('route-details', ['uses' => 'Api\DriverApiController@routeDetails', 'as' => 'route-details']);
    Route::post('route-shops', ['uses' => 'Api\DriverApiController@routeShops', 'as' => 'route-shops']);
    Route::post('add-customer', ['uses' => 'Api\DriverApiController@addCustomer', 'as' => 'add-customer']);
    Route::post('customer-details', ['uses' => 'Api\DriverApiController@customerDetails', 'as' => 'customer-details']);
    Route::post('customer-update', ['uses' => 'Api\DriverApiController@customerUpdate', 'as' => 'customer-update']);

    Route::post('update-delivary-status', ['uses' => 'Api\DriverApiController@updateDelivaryStatus', 'as' => 'update-delivary-status']);
    
    Route::post('vehicle-details', ['uses' => 'Api\DriverApiController@vehicleDetails', 'as' => 'vehicle-details']);
    Route::post('profile', ['uses' => 'Api\DriverApiController@profile', 'as' => 'profile']);
    Route::post('profile-update', ['uses' => 'Api\DriverApiController@UpdateProfile', 'as' => 'profile-update']);
    Route::post('driver-completed-deliveries', ['uses' => 'Api\DriverApiController@driverCompletedDeliveries', 'as' => 'driver-completed-deliveries']);
    
    Route::post('invoice-data', ['uses' => 'Api\ProductApiController@getInvoiceData', 'as' => 'invoice-data']);
    Route::post('get-invoice', ['uses' => 'Api\ProductApiController@generatePdf', 'as' => 'get-invoice']);
    
    Route::post('shop-sequence', ['uses' => 'Api\DriverApiController@shopSequence', 'as' => 'shop-sequence']);
    Route::post('invoice-list', ['uses' => 'Api\ProductApiController@invoiceList', 'as' => 'invoice-list']);
    Route::post('shop-filter', ['uses' => 'Api\DriverApiController@routeShopsFilter', 'as' => 'shop-filter']);
    
    Route::post('driver-attendance', ['uses' => 'Api\DriverApiController@driverAttendance', 'as' => 'driver-attendance']);
    Route::post('assigned-products', ['uses' => 'Api\DriverApiController@assignedProducts', 'as' => 'driver-assigned-products']);
    Route::post('verified-products', ['uses' => 'Api\DriverApiController@acceptProducts', 'as' => 'driver-verified-products']);
    
    Route::post('store-product-replacement', ['uses' => 'Api\DriverApiController@storeShopProductReplacement', 'as' => 'store-product-replacement']);
    Route::post('store-product-replacement-list', ['uses' => 'Api\DriverApiController@driverReplaceProductList', 'as' => 'store-product-replacement-list']);
    Route::post('daily-summary', ['uses' => 'Api\DriverApiController@dailySummary', 'as' => 'driver-daily-summary']);
    Route::post('accept-assigned-products', ['uses' => 'Api\DriverApiController@acceptAssignedProducts', 'as' => 'accept-assigned-products']);
    Route::post('product-stock', ['uses' => 'Api\DriverApiController@driverProductStock', 'as' => 'product-stock']);
    Route::post('product-list', ['uses' => 'Api\DriverApiController@productList', 'as' => 'driver-product-list']);
    Route::get('daily-settlement', ['uses' => 'Api\DriverDailySettlementController@getByDriver', 'as' => 'driver-daily-settlement-list']);
    Route::post('daily-settlement', ['uses' => 'Api\DriverDailySettlementController@store', 'as' => 'driver-daily-settlement']);
    Route::match(['get', 'post'], 'daily-stats', ['uses' => 'Api\DriverDailySettlementController@dailyStats', 'as' => 'driver-daily-stats']);
    Route::match(['get', 'post'], 'daily-product-summary', ['uses' => 'Api\DriverDailySettlementController@dailyProductSummary', 'as' => 'driver-daily-product-summary']);

    Route::post('shop-invoice-history', ['uses' => 'Api\ShopInvoiceHistoryController@index', 'as' => 'shop-invoice-history']);
    Route::post('shop-invoice-history/update-payment', ['uses' => 'Api\ShopInvoiceHistoryController@updatePayment', 'as' => 'shop-invoice-history-update-payment']);
});

Route::get('product-list', ['uses' => 'Api\ProductApiController@productList', 'as' => 'product-list']);


Route::prefix('sales-executive')->group(function() {
    Route::post('routes', ['uses' => 'Api\SalesExecutiveController@routeList', 'as' => 'route-list']);
    Route::post('add-shop', ['uses' => 'Api\SalesExecutiveController@addShop', 'as' => 'add-shop']);
    Route::post('shop-list', ['uses' => 'Api\SalesExecutiveController@shopList', 'as' => 'shop-list']);
    Route::post('shop-details', ['uses' => 'Api\SalesExecutiveController@getSingleShop', 'as' => 'shop-details']);
    Route::post('shop-visit', ['uses' => 'Api\SalesExecutiveController@shopVisit', 'as' => 'shop-visit']);
    
    Route::post('punch-in', ['uses' => 'Api\SalesExecutiveController@salesExecutivePunchIn', 'as' => 'sales-executive-punch-in']);
    Route::post('punch-out', ['uses' => 'Api\SalesExecutiveController@salesExecutivePunchOut', 'as' => 'sales-executive-punch-out']);
    Route::post('break', ['uses' => 'Api\SalesExecutiveController@salesExecutiveBreak', 'as' => 'sales-executive-break']);
    
    Route::post('area-list', ['uses' => 'Api\SalesExecutiveController@salesExecutiveArea', 'as' => 'sales-executive-area-list']);
    
});
