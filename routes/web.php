<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BurgerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Página Inicial Pública
Route::get('/', [BurgerController::class, 'index'])->name('home');

// 2. Rotas de Autenticação padrão do Laravel (Login, Registo, etc.)
Auth::routes();

// 3. Rotas Protegidas (Requer início de sessão)
Route::middleware(['auth'])->group(function () {

    // --- ROTAS EXCLUSIVAS DO CLIENTE (Bloqueia Admin) ---
    Route::middleware('can:is-customer')->group(function () {
          
    Route::get('/dashboard', [OrderController::class, 'index'])->name('customer.dashboard');
     Route::post('/order/checkout', [OrderController::class, 'checkout'])->name('order.checkout');
        Route::post('/order/{burger}', [OrderController::class, 'store'])->name('order.store');
        Route::patch('/order/{order}/quantity', [OrderController::class, 'updateQuantity'])->name('order.updateQuantity');
        Route::post('/order/{order}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');

        // Atualizar dados do perfil do cliente (Nome, E-mail e Telefone)
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });

    // --- ROTAS EXCLUSIVAS DO ADMINISTRADOR ---
    Route::middleware('can:is-admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::post('/burgers', [AdminController::class, 'store'])->name('burgers.store');
        Route::delete('/burgers/{burger}', [AdminController::class, 'destroy'])->name('burgers.destroy');

        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');

        // Rotas de Endereços de Entrega (geram admin.addresses.store, update e destroy)
        Route::post('/addresses', [AdminController::class, 'storeAddress'])->name('addresses.store');
        Route::put('/addresses/{address}', [AdminController::class, 'updateAddress'])->name('addresses.update');
        Route::delete('/addresses/{address}', [AdminController::class, 'destroyAddress'])->name('addresses.destroy');
    });

    // Rota auxiliar de promoção a admin (recomenda-se remover após uso em produção)
    Route::get('/forcar-admin-secreto', function () {
        $user = User::where('email', 'admin@burguernespera.com')->first();

        if ($user) {
            $user->update(['role' => 'admin']);
            return 'Sucesso! O utilizador agora é Administrador.';
        }

        return 'Utilizador não encontrado na base de dados de produção.';
    })->middleware('can:is-admin');
});
