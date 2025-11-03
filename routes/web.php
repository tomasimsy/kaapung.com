<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\WorkTableController;
// use App\Livewire\Edit;
use App\Http\Controllers\SignaturePadController;
use App\Http\Controllers\SignatureController;
use App\Http\Controllers\PDFController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\FileNumberController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\ExpenseController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Welcome page is set to Home
Route::get('/', function() {
    return view('home');
});

//Direct to this page after login.
Route::get('/about_us', [AboutUsController::class, 'index'])->name('about_us');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/contact_us', [ContactUsController::class, 'index'])->name('contact_us');
Route::get('/service_area', [ServiceAreaController::class, 'index'])->name('service_area');
Route::get('/commercial_roofs', [CommercialRoofsController::class, 'index'])->name('commercial_roofs');
Route::get('/charlotte', [LocationController::class, 'charlotte'])->name('charlotte');
Route::get('/freequote', [QuoteFormController::class, 'index'])->name('freequote');






//Direct to Admin page
// Route::get('/Admin/index', App\Http\Controllers\AdminController::class);
// Route::get('/Admin/index', [AdminController::class, 'index'])->name('admin');
Route::get('/guest', [GuestController::class, 'index'])->name('guest');
Route::get('/student/index', [StudentController::class, 'index'])->name('student')->middleware('auth');



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('create');
    })->name('dashboard');
});



Route::get('upload', [ImageController::class, 'create']);
Route::get('work_table', [WorkTableController::class, 'index'])->name('table')->middleware('auth');
Route::post('upload', [ImageController::class, 'store'])->middleware('auth');;
Route::get('create', [ImageController::class, 'index'])->name('create')->middleware('auth');
Route::get('show/{id}', [ImageController::class, 'show'])->name('show')->middleware('auth');
Route::post('/file_number/update/{id}', [FileNumberController::class, 'update'])->name('file-number.update');
Route::get('/file-number/{file_number}',  \App\Livewire\FileNumber::class)->name('file_number')->middleware('auth');

Route::post('/store', [ImageController::class, 'store'])->name('store');
// onesquareroof.com route
 Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
});


Route::put('/update/{id}', [ImageController::class, 'update'])->name('update')->middleware('auth');;;
Route::get('/edit/{id}', \App\Livewire\Edit::class)->name('edit')->middleware('auth');;;


//Signature Pad
Route::get('/sign/{id}', [ImageController::class, 'sign'])->name('signature.sign');
Route::post('/signature/save/{id}', [ImageController::class, 'saveSignature'])->name('signature.save');
Route::post('/images/{id}/save-signature', [PDFController::class, 'saveSignature'])->name('saveSignature');
Route::put('/saveSignature/{id}', [PDFController::class, 'saveSignature'])->name('saveSignature');



//Tempoary Link
Route::get('/sign/{id}', \App\Livewire\WorkTableEdit::class)->name('sign')->middleware('signed');;
Route::put('/updateTemp/{id}', [ImageController::class, 'updateTemp'])->name('updateTemp');

//Expired link
Route::get('/link-expired', function () {
    return view('link_expired');
})->name('link.expired');

// PDF Controller
Route::get('/pdf', [PDFController::class, 'generatePDF'])->name('pdf');
Route::get('/generate-pdf/{file_number}', [PdfController::class, 'generatePDF']);
Route::get('/view-pdf/{file_number}', [PdfController::class, 'viewPDF']);
Route::post('/save-signature', [ImageController::class, 'saveSignature']); //Save signature from viewPDF PDFGenrate


//Delete Featured Routes

Route::delete('/images/{id}', [ImageController::class, 'destroy'])->name('destroy')->middleware('auth');;;;
Route::post('/images/{id}/restore', [ImageController::class, 'restore'])->name('restore')->middleware('auth');;;;
Route::delete('/images/{id}/force-delete', [ImageController::class, 'forceDelete'])->name('forceDelete')->middleware('auth');;;;


//Transaction Controller
Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction');


//Deposit/Expense route
Route::post('/deposits', [DepositController::class, 'store'])->name('deposits.store');
Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
