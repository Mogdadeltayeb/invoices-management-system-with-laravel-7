<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.login');
});

// Authentication routes
Auth::routes();

// موارد عامة غير محمية (إذا احتجت حماية تحطها داخل مجموعة auth)
Route::resource('invoices', 'InvoicesController');
Route::resource('sections', 'SectionsController');
Route::resource('products', 'ProductsController');

Route::post('delete_file', 'InvoicesDetailsController@destroy')->name('delete_file'); // لا تكرر
Route::resource('InvoicesAttachments', 'InvoicesAttachmentsController');

Route::get('/section/{id}', 'InvoicesController@getproducts')->name('section.products');
Route::get('/edit_invoice/{id}', 'InvoicesController@edit')->name('invoices.edit');
Route::get('/InvoicesDetails/{id}', 'InvoicesDetailsController@edit')->name('invoices.details.edit');
Route::get('/status_show/{id}', 'InvoicesController@show')->name('status_show');
Route::get('invoices_paid', 'InvoicesController@invoices_paid')->name('invoices.paid');
Route::get('invoices_unpaid', 'InvoicesController@invoices_unpaid')->name('invoices.unpaid');
Route::get('invoices_partially_paid', 'InvoicesController@invoices_partially_paid')->name('invoices.partially_paid');
Route::post('/status_update/{id}', 'InvoicesController@status_update')->name('status_update');
Route::get('download/{invoice_number}/{file_name}', 'InvoicesDetailsController@get_file')->name('invoices.download');
Route::get('View_file/{invoice_number}/{file_name}', 'InvoicesDetailsController@open_file')->name('invoices.view_file');

Route::resource('archive', 'InvoiceAchiveController');
Route::get('Print_invoice/{id}', 'InvoicesController@Print_invoice')->name('invoices.print');
Route::get('export_invoices', 'InvoicesController@export')->name('invoices.export');

Route::get('/home', 'HomeController@index')->name('home');
// تقرير الفواتير

Route::get('/invoices_report', 'InvoicesReportController@index');
Route::post('/Search_invoices', 'InvoicesReportController@Search_invoices')->name('invoices.search');
Route::get('/customers_report', 'CustomersReportController@index');

Route::post('Search_customers', 'CustomersReportController@Search_customers');

Route::get('MarkAsRead_all','InvoicesController@MarkAsRead_all')->name('MarkAsRead_all');

Route::get('unreadNotifications_count', 'InvoicesController@unreadNotifications_count')->name('unreadNotifications_count');

Route::get('unreadNotifications', 'InvoicesController@unreadNotifications')->name('unreadNotifications');


// المحمية بالمصادقة
Route::group(['middleware' => ['auth']], function () {
    Route::resource('roles', 'RoleController');
    Route::resource('users', 'UserController');
});

// هذا الـ catch-all يجب أن يكون في الآخر، لكن كن حذرًا: 
// إذا كان يقصد صفحات ثابتة، تأكد أنه لا يطغى على الراوتات الأخرى.
Route::get('/{page}', 'AdminController@index')->name('admin.page');
