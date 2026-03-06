<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

/* |-------------------------------------------------------------------------- | Web Routes |-------------------------------------------------------------------------- | | Here is where you can register web routes for your application. These | routes are loaded by the RouteServiceProvider within a group which | contains the "web" middleware group. Now create something great! | */

$prefix = (request()->segment(1) == 'crm') ? 'crm' : '';

Route::group(['prefix' => $prefix], function () {

    Route::get('/', function () {
        return redirect()->to(url('/login'));
    })->name('home');

    // AUTH ROUTES
    Route::middleware('guest')->group(function () {
        Route::controller(AuthController::class)->group(function () {
            Route::get('/login', 'showLogin')->name('login');
            Route::post('/login', 'login')->name('login.submit');
            Route::get('/register', 'showRegister')->name('register');
            Route::post('/register', 'register')->name('register.submit');
        });
    });
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
            return view('dashboard.index');
        }
        )->name('dashboard');

        // Admin Routes
        Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
            Route::get('/dashboard/{persona?}', function ($persona = null) {
                    return view('admin.dashboard.index', compact('persona'));
                }
                )->name('dashboard');
                Route::get('/impersonate/{id}', [\App\Http\Controllers\Admin\ImpersonateController::class , 'start'])->name('impersonate');
                Route::get('/auto-login/{role}/{name}', [AuthController::class , 'autoLogin'])->name('autologin');

                // Lead Routes
                Route::group(['prefix' => 'leads', 'as' => 'leads.'], function () {
                    Route::get('/', function () {
                            return view('admin.leads.index');
                        }
                        )->name('index');
                        Route::get('/add', function () {
                            return view('admin.leads.create');
                        }
                        )->name('create');
                        Route::get('/edit/{id}', function ($id) {
                            return view('admin.leads.edit', compact('id'));
                        }
                        )->name('edit');
                        Route::get('/show/{id}', function ($id) {
                            return view('admin.leads.show', compact('id'));
                        }
                        )->name('show');
                    }
                    );

                    Route::group(['prefix' => 'vendors', 'as' => 'vendors.'], function () {
                    Route::get('/', function () {
                            return view('admin.vendors.index');
                        }
                        )->name('index');
                        Route::get('/add', function () {
                            return view('admin.vendors.create');
                        }
                        )->name('add');
                        Route::get('/edit/{id}', function ($id) {
                            return view('admin.vendors.edit', compact('id'));
                        }
                        )->name('edit');
                        Route::get('/show/{id}', function ($id) {
                            return view('admin.vendors.show', compact('id'));
                        }
                        )->name('show');
                        Route::get('/history/{id?}', function ($id = null) {
                            return view('admin.vendors.history', compact('id'));
                        }
                        )->name('purchase_history');
                        Route::get('/purchase/add', function () {
                            return view('admin.vendors.purchase_create');
                        }
                        )->name('purchase.add');
                        Route::get('/purchase/edit/{id}', function ($id) {
                            return view('admin.vendors.purchase_edit', compact('id'));
                        }
                        )->name('purchase.edit');
                        Route::get('/purchase/show/{id}', function ($id) {
                            return view('admin.vendors.purchase_show', compact('id'));
                        }
                        )->name('purchase.show');
                    }
                    );

                    Route::get('/users/{action?}/{id?}', function ($action = 'list', $id = null) {
                    return view('admin.users.index', compact('action', 'id'));
                }
                )->name('users.index');

                Route::get('/profile', function () {
                    return view('admin.profile.index');
                }
                )->name('profile');





            }
            );

            // Sales Routes
            Route::group(['prefix' => 'sales', 'as' => 'sales.'], function () {
            Route::get('/dashboard/{persona?}', function ($persona = null) {
                    return view('pages.sales.dashboard', compact('persona'));
                }
                )->name('dashboard');
                Route::group(['prefix' => 'leads', 'as' => 'leads.'], function () {
                    Route::get('/', function () {
                            return view('pages.sales.leads.index');
                        }
                        )->name('index');
                        Route::get('/list/{status?}', function ($status = 'all') {
                            return view('pages.sales.leads.list', compact('status'));
                        }
                        )->name('list');

                        Route::get('/show/{id}', function ($id) {
                            return view('pages.sales.leads.detail', compact('id'));
                        }
                        )->name('show');
                    }
                    );

                    Route::get('/followups', function () {
                    return view('pages.sales.followups');
                }
                )->name('followups');

            }
            );

            // Designer Routes
            Route::group(['prefix' => 'designer', 'as' => 'designer.'], function () {
            Route::get('/dashboard/{persona?}', function ($persona = null) {
                    return view('pages.designer.dashboard', compact('persona'));
                }
                )->name('dashboard');
                Route::get('/queue', function () {
                    return view('pages.designer.queue');
                }
                )->name('queue');

            }
            );

            // Accounts Routes
            Route::group(['prefix' => 'accounts', 'as' => 'accounts.'], function () {
            Route::get('/dashboard/{persona?}', function ($persona = null) {
                    return view('pages.accounts.dashboard', compact('persona'));
                }
                )->name('dashboard');

                Route::get('/quotations', function () {
                    return view('pages.accounts.quotations');
                }
                )->name('quotations');
            }
            );

            // Operations Routes
            Route::group(['prefix' => 'operations', 'as' => 'operations.'], function () {
            Route::get('/dashboard/{persona?}', function ($persona = null) {
                    return view('pages.operations.dashboard', compact('persona'));
                }
                )->name('dashboard');
                Route::get('/projects', function () {
                    return view('pages.operations.projects');
                }
                )->name('projects');
                Route::get('/purchases', function () {
                    return view('pages.operations.purchases');
                }
                )->name('purchases');
            }
            );

            Route::get('/admin/impersonate/stop/now', [\App\Http\Controllers\Admin\ImpersonateController::class , 'stop'])->name('impersonate.stop');
        });
