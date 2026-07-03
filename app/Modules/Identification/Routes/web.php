<?php

use App\Modules\Identification\Http\Controllers\CarnetController;
use App\Modules\Identification\Http\Controllers\OrganigramaController;
use App\Modules\Identification\Http\Controllers\PlantillaCarnetController;
use App\Modules\Identification\Http\Controllers\VisitanteController;
use Illuminate\Support\Facades\Route;

Route::prefix('carnets')
    ->name('identification.')
    ->group(function () {
        Route::get('/', [CarnetController::class, 'index'])->name('index');
        Route::post('/generar', [CarnetController::class, 'generar'])->name('generate');
        Route::post('/vista-previa', [CarnetController::class, 'vistaPrevia'])->name('preview');
        Route::post('/contacto', [CarnetController::class, 'actualizarContacto'])->name('contact.update');

        Route::get('/plantillas', [PlantillaCarnetController::class, 'index'])->name('plantillas.index');
        Route::get('/plantillas/{plantilla}/editar', [PlantillaCarnetController::class, 'edit'])->name('plantillas.edit');
        Route::put('/plantillas/{plantilla}', [PlantillaCarnetController::class, 'update'])->name('plantillas.update');

        Route::get('/organigrama', [OrganigramaController::class, 'index'])->name('organigrama.index');
        Route::get('/organigrama/crear', [OrganigramaController::class, 'create'])->name('organigrama.create');
        Route::post('/organigrama', [OrganigramaController::class, 'store'])->name('organigrama.store');
        Route::get('/organigrama/{organigrama}/editar', [OrganigramaController::class, 'edit'])->name('organigrama.edit');
        Route::put('/organigrama/{organigrama}', [OrganigramaController::class, 'update'])->name('organigrama.update');
        Route::delete('/organigrama/{organigrama}', [OrganigramaController::class, 'destroy'])->name('organigrama.destroy');

        Route::get('/visitantes', [VisitanteController::class, 'index'])->name('visitantes.index');
        Route::get('/visitantes/crear', [VisitanteController::class, 'create'])->name('visitantes.create');
        Route::post('/visitantes', [VisitanteController::class, 'store'])->name('visitantes.store');
        Route::get('/visitantes/{visitante}/editar', [VisitanteController::class, 'edit'])->name('visitantes.edit');
        Route::put('/visitantes/{visitante}', [VisitanteController::class, 'update'])->name('visitantes.update');
    });
