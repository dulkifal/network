<?php

use App\Http\Controllers\clientsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/clients',
   [clientsController::class, 'index' ]
)->name('clients.index'
);

Route::get('/clients/create',
 [clientsController::class, 'create' ]
) ->name('clients.create'
);
Route::get('/clients/{client}',
   [clientsController::class, 'show' ]
)->name('clients.show'
);
Route::post('/clients',
[clientsController::class, 'store' ]
)->name('clients.store'
);
Route::delete('/clients/{client}',
   [clientsController::class, 'destroy' ]
)->name('clients.destroy'
);