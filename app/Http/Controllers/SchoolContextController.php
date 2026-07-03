<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\Request;

class SchoolContextController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'school_id' => ['nullable', 'exists:schools,id'],
        ]);

        abort_unless($request->user()?->hasRole('Super Administrador'), 403);

        if ($request->filled('school_id')) {
            $request->session()->put('current_school_id', (int) $request->input('school_id'));
        } else {
            $request->session()->forget('current_school_id');
        }

        $message = 'Colegio seleccionado correctamente.';
        $referer = $request->headers->get('referer', route('dashboard'));
        $path = parse_url($referer, PHP_URL_PATH) ?: '';

        // Evitar quedarse en una ficha/detalle de otro colegio tras cambiar contexto.
        if (preg_match('#/\d+(/editar|/edit)?/?$#', $path)) {
            $listPath = preg_replace('#/\d+(/editar|/edit)?/?$#', '', $path);

            return redirect($listPath !== '' ? $listPath : route('dashboard'))
                ->with('success', $message);
        }

        return redirect()->to($referer)->with('success', $message);
    }
}
