<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', function(){ return redirect('/login'); });

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected admin dashboard
Route::middleware('auth')->group(function(){
    Route::get('/admin/dashboard', function(){
        return view('admin.dashboard');
    })->name('admin.dashboard');
});
// Product routing on admin
Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::get('/products/create', [ProductController::class, 'create'])
        ->name('products.create');

        Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    

        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->name('products.edit');

    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->name('products.update');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->name('products.destroy');

        
});
// End product routing 

    Route::get('/admin/users', [UserController::class, 'index'])
    ->name('users.index');

    Route::post('/admin/currency', function (\Illuminate\Http\Request $request) {
    session(['admin_currency' => $request->currency]);
    return back();
})->middleware('auth')->name('admin.currency');

Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{id}/edit', [\App\Http\Controllers\OrderController::class, 'edit'])
        ->name('orders.edit');

    Route::post('/orders/{id}/update', [\App\Http\Controllers\OrderController::class, 'update'])
        ->name('orders.update');

    Route::delete('/orders/{id}', [\App\Http\Controllers\OrderController::class, 'destroy'])
        ->name('orders.destroy');
});

