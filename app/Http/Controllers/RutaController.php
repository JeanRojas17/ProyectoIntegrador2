<?php

namespace App\Http\Controllers;

use App\Http\Requests\RutaRequest;
use App\Models\Ruta;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class RutaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $buscar = $request->input('buscar');

        $rutas = Ruta::query()
            ->when($user->esConductor(), function ($query) use ($user) {
                $query->whereHas('envios', fn ($envios) => $envios->where('conductor_id', $user->conductor?->id ?? 0));
            })
            ->when($buscar, function ($query, $buscar) {
                $buscar = mb_strtolower($buscar);

                $query->where(function ($q) use ($buscar) {
                    $q->whereRaw('LOWER(origen) LIKE ?', ["%{$buscar}%"])
                        ->orWhereRaw('LOWER(destino) LIKE ?', ["%{$buscar}%"]);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('rutas.index', compact('rutas'));
    }

    public function create(): View
    {
        return view('rutas.create');
    }

    public function store(RutaRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $calculados = $this->calcularRuta($datos['origen'], $datos['destino']);

        if (! $calculados) {
            return back()->withInput()->withErrors([
                'origen' => 'No se pudo calcular la distancia y el tiempo. Verifica que origen y destino sean válidos.',
            ]);
        }

        Ruta::create($datos + $calculados);

        return redirect()->route('rutas.index')
            ->with('success', 'Ruta registrada correctamente.');
    }

    public function show(Ruta $ruta): View
    {
        $user = auth()->user();

        if ($user->esConductor()) {
            $conductorId = $user->conductor?->id;

            abort_unless(
                $conductorId && $ruta->envios()->where('conductor_id', $conductorId)->exists(),
                403,
                'Solo puedes consultar las rutas de tus envíos asignados.'
            );

            $ruta->load(['envios' => fn ($envios) => $envios->where('conductor_id', $conductorId)]);
        } else {
            $ruta->load('envios');
        }

        return view('rutas.show', compact('ruta'));
    }

    public function edit(Ruta $ruta): View
    {
        return view('rutas.edit', compact('ruta'));
    }

    public function update(RutaRequest $request, Ruta $ruta): RedirectResponse
    {
        $datos = $request->validated();
        $calculados = $this->calcularRuta($datos['origen'], $datos['destino']);

        if (! $calculados) {
            return back()->withInput()->withErrors([
                'origen' => 'No se pudo calcular la distancia y el tiempo. Verifica que origen y destino sean válidos.',
            ]);
        }

        $ruta->update($datos + $calculados);

        return redirect()->route('rutas.index')
            ->with('success', 'Ruta actualizada correctamente.');
    }

    public function destroy(Ruta $ruta): RedirectResponse
    {
        $ruta->delete();

        return redirect()->route('rutas.index')
            ->with('success', 'Ruta eliminada correctamente.');
    }

    private function calcularRuta(string $origen, string $destino): ?array
    {
        try {
            $puntos = [];

            foreach ([$origen, $destino] as $texto) {
                $respuesta = Http::withHeaders([
                    'User-Agent' => 'TransportesRBL/1.0 (calculadora de rutas)',
                ])->timeout(10)->get('https://nominatim.openstreetmap.org/search', [
                    'format' => 'jsonv2',
                    'limit' => 1,
                    'countrycodes' => 'co',
                    'accept-language' => 'es',
                    'q' => $texto,
                ]);

                $resultados = $respuesta->json();

                if (! $respuesta->successful() || empty($resultados[0]['lat']) || empty($resultados[0]['lon'])) {
                    return null;
                }

                $puntos[] = $resultados[0];
            }

            [$inicio, $fin] = $puntos;

            $respuesta = Http::timeout(15)->get(
                sprintf(
                    'https://router.project-osrm.org/route/v1/driving/%s,%s;%s,%s',
                    $inicio['lon'],
                    $inicio['lat'],
                    $fin['lon'],
                    $fin['lat']
                ),
                ['overview' => 'false']
            );

            $rutaCalculada = $respuesta->json('routes.0');

            if (! $respuesta->successful() || empty($rutaCalculada['distance']) || empty($rutaCalculada['duration'])) {
                return null;
            }

            return [
                'distancia_km' => round($rutaCalculada['distance'] / 1000, 2),
                'tiempo_estimado_horas' => round($rutaCalculada['duration'] / 3600, 2),
            ];
        } catch (ConnectionException $e) {
            return null;
        }
    }
}
