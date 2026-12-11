<x-app-layout>
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">{{ $indicador['titulo'] }} – {{ $importacion->periodo_label }}</h2>
            <p class="text-sm text-gray-500">{{ $indicador['descripcion'] }}</p>
        </div>
        <a href="{{ route('indicadores.index') }}" class="text-sm text-blue-700 hover:underline">← Volver al historial</a>
    </div>
</x-slot>

<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <div class="bg-white rounded-xl shadow-sm p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-sm text-gray-500">Equipos que componen este total</p>
                <p class="text-3xl font-bold text-gray-800">{{ number_format($indicador['total']) }}</p>
            </div>
            <div class="text-sm text-gray-500">
                Período evaluado: <span class="font-semibold text-gray-700">{{ $importacion->periodo_label }}</span>
                <br>Importación: {{ $importacion->archivo_original }}
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-4 border-b flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="font-semibold text-gray-800">Listado de equipos</h3>
                    <p class="text-xs text-gray-500 mt-1">Se muestran {{ $equipos->firstItem() ?? 0 }}–{{ $equipos->lastItem() ?? 0 }} de {{ number_format($equipos->total()) }} registros.</p>
                </div>
                <a href="{{ route('indicadores.show', $importacion) }}" class="text-sm text-blue-700 hover:underline">Ver inventario completo</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-xs">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            @foreach(['TAG', 'Dispositivo', 'ID dispositivo', 'Sistema operativo', 'RAM (MB)', 'Procesador', 'Propietario', 'Fecha compra estimada', 'Antigüedad (meses)', 'Estado soporte'] as $heading)
                                <th class="px-3 py-3 text-left whitespace-nowrap">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($equipos as $equipo)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 whitespace-nowrap">{{ $equipo->tag ?: '—' }}</td>
                                <td class="px-3 py-2 whitespace-nowrap font-medium">{{ $equipo->dispositivo ?: '—' }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">{{ $equipo->id_dispositivo ?: '—' }}</td>
                                <td class="px-3 py-2">{{ $equipo->sistema_operativo ?: '—' }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">{{ $equipo->ram_mb !== null ? number_format($equipo->ram_mb) : '—' }}</td>
                                <td class="px-3 py-2">{{ $equipo->tipo_cpu ?: '—' }}</td>
                                <td class="px-3 py-2">{{ $equipo->propietario ?: '—' }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">{{ $equipo->fecha_compra_estimada?->format('m/Y') ?? 'Sin dato' }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">{{ $equipo->antiguedad_meses ?? '—' }}</td>
                                <td class="px-3 py-2 whitespace-nowrap">{{ $equipo->estado_soporte ? str_replace('_', ' ', ucfirst($equipo->estado_soporte)) : '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="px-3 py-8 text-center text-gray-500">No existen equipos para este indicador en la medición seleccionada.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">{{ $equipos->links() }}</div>
        </div>
    </div>
</div>
</x-app-layout>
