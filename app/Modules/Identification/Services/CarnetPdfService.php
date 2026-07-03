<?php

namespace App\Modules\Identification\Services;

use App\Models\School;
use App\Modules\Identification\Models\CarnetIdentificacion;
use App\Modules\Identification\Models\PlantillaCarnet;
use App\Support\QrCodeHelper;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CarnetPdfService
{
    public function __construct(
        protected PersonaBusquedaService $busqueda,
        protected AccesoVerificacionService $acceso
    ) {}

    public function plantillaParaColegio(int $colegioId): PlantillaCarnet
    {
        return PlantillaCarnet::withoutGlobalScopes()
            ->where('colegio_id', $colegioId)
            ->where('activo', true)
            ->firstOrCreate(
                ['colegio_id' => $colegioId, 'nombre' => 'Modelo estándar'],
                [
                    'encabezado' => 'Carnet de identificación',
                    'color_estudiante' => '#2563eb',
                    'color_docente' => '#059669',
                    'color_director' => '#7c3aed',
                    'color_secretaria' => '#d97706',
                    'color_visitante' => '#64748b',
                ]
            );
    }

    public function prepararCarnets(array $claves): Collection
    {
        return collect($claves)
            ->map(fn ($clave) => $this->busqueda->resolver($clave))
            ->filter()
            ->map(function (array $persona) {
                $plantilla = $this->plantillaParaColegio($persona['colegio_id']);
                $colegio = School::find($persona['colegio_id']);
                $token = $this->acceso->tokenParaPersona($persona);
                $verifyUrl = route('access.verify', $token);
                $codigo = $this->registrarCarnet($persona, $plantilla, $token);

                return [
                    ...$persona,
                    'plantilla' => $plantilla,
                    'colegio' => $colegio,
                    'color' => $plantilla->colorPara($persona['tipo']),
                    'codigo_carnet' => $codigo,
                    'token_acceso' => $token,
                    'verify_url' => $verifyUrl,
                    'qr_base64' => QrCodeHelper::base64Png($verifyUrl, 110),
                ];
            });
    }

    public function download(array $claves)
    {
        $carnets = $this->prepararCarnets($claves);

        abort_if($carnets->isEmpty(), 404, 'No se encontraron personas para generar carnets.');

        $pdf = Pdf::loadView('modules.identification.pdf.carnets', [
            'carnets' => $carnets,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('fotochecks-'.now()->format('Ymd-His').'.pdf');
    }

    public function preview(array $claves)
    {
        $carnets = $this->prepararCarnets($claves);

        abort_if($carnets->isEmpty(), 404, 'No se encontraron personas para generar carnets.');

        return Pdf::loadView('modules.identification.pdf.carnets', [
            'carnets' => $carnets,
        ])->setPaper('a4', 'portrait')->stream('fotochecks.pdf');
    }

    protected function registrarCarnet(array $persona, PlantillaCarnet $plantilla, string $token): string
    {
        $codigo = strtoupper(Str::random(8));

        CarnetIdentificacion::withoutGlobalScopes()->create([
            'colegio_id' => $persona['colegio_id'],
            'plantilla_carnet_id' => $plantilla->id,
            'tipo_persona' => $persona['tipo'],
            'persona_tipo' => $persona['persona_tipo'],
            'persona_id' => $persona['persona_id'],
            'numero_documento' => $persona['documento'],
            'nombres_completos' => $persona['nombres_completos'],
            'correo' => $persona['correo'],
            'telefono' => $persona['telefono'],
            'foto_ruta' => $persona['foto'],
            'cargo' => $persona['cargo'],
            'codigo_carnet' => $token,
            'generado_en' => now(),
        ]);

        return $codigo;
    }
}
