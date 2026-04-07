

@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">

        <!-- Content -->
        <main class="flex-1 p-8">

            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard</h1>
                <p class="text-gray-600">Resumen general de tu negocio</p>
            </div>

            <!-- Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">

                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-blue-100 text-sm font-medium uppercase tracking-wide">Clientes</h2>
                            <p class="text-white text-3xl font-bold mt-2">{{ $totalClientes }}</p>
                        </div>
                        <div class="bg-blue-400 bg-opacity-30 p-3 rounded-full">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-green-100 text-sm font-medium uppercase tracking-wide">Ventas Totales</h2>
                            <p class="text-white text-3xl font-bold mt-2">${{ $totalVentas }}</p>
                        </div>
                        <div class="bg-green-400 bg-opacity-30 p-3 rounded-full">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-purple-100 text-sm font-medium uppercase tracking-wide">Pedidos</h2>
                            <p class="text-white text-3xl font-bold mt-2">{{ $totalPedidos }}</p>
                        </div>
                        <div class="bg-purple-400 bg-opacity-30 p-3 rounded-full">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>
<div class="bg-white p-6 rounded-xl shadow-lg mt-6">
    <h2 class="text-lg font-bold mb-4 text-gray-800">Pedidos por estado</h2>
    <canvas id="estadoChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const estadoPedidos = {!! json_encode($estadoPedidos) !!};
        
        if (!estadoPedidos || estadoPedidos.length === 0) {
            console.log('No hay datos de pedidos disponibles');
            return;
        }

        // Mapeo de colores por estado
        const coloresEstado = {
            'pendiente': { bg: 'rgba(255, 159, 64, 0.8)', border: 'rgba(255, 159, 64, 1)' },
            'aprobado': { bg: 'rgba(75, 192, 75, 0.8)', border: 'rgba(75, 192, 75, 1)' },
            'desaprobado': { bg: 'rgba(220, 53, 69, 0.8)', border: 'rgba(220, 53, 69, 1)' },
            'enviado': { bg: 'rgba(23, 162, 184, 0.8)', border: 'rgba(23, 162, 184, 1)' },
            'entregado': { bg: 'rgba(111, 66, 193, 0.8)', border: 'rgba(111, 66, 193, 1)' }
        };

        const estados = estadoPedidos.map(p => p.estado);
        const cantidades = estadoPedidos.map(p => p.total);
        
        // Generar colores basados en estados reales
        const backgroundColors = estados.map(estado => coloresEstado[estado]?.bg || 'rgba(100, 100, 100, 0.8)');
        const borderColors = estados.map(estado => coloresEstado[estado]?.border || 'rgba(100, 100, 100, 1)');

        const ctx = document.getElementById('estadoChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: estados.map(e => e.charAt(0).toUpperCase() + e.slice(1)),
                datasets: [{
                    label: 'Cantidad de Pedidos',
                    data: cantidades,
                    backgroundColor: backgroundColors,
                    borderColor: borderColors,
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    });
</script>
            <!-- Tabla -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Últimos pedidos</h2>
                    <a href="{{ route('pedidos.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                        Ver todos
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="p-4 text-gray-600 font-semibold">ID</th>
                                <th class="p-4 text-gray-600 font-semibold">Cliente</th>
                                <th class="p-4 text-gray-600 font-semibold">Total</th>
                                <th class="p-4 text-gray-600 font-semibold">Estado</th>
                            </tr>
                        </thead>
                    <tbody>
                    @foreach($pedidos as $pedido)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-200">
                        <td class="p-4 font-medium text-gray-900">#{{ $pedido->id }}</td>
                        <td class="p-4 text-gray-700">{{ $pedido->cliente }}</td>
                        <td class="p-4 font-semibold text-green-600">${{ $pedido->total }}</td>
                        <td class="p-4">
                            <select class="estado-select border border-gray-300 rounded-lg px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" data-pedido-id="{{ $pedido->id }}">
                                <option value="pendiente" {{ $pedido->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="aprobado" {{ $pedido->estado == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                                <option value="desaprobado" {{ $pedido->estado == 'desaprobado' ? 'selected' : '' }}>Desaprobado</option>
                                <option value="enviado" {{ $pedido->estado == 'enviado' ? 'selected' : '' }}>Enviado</option>
                                <option value="entregado" {{ $pedido->estado == 'entregado' ? 'selected' : '' }}>Entregado</option>
                            </select>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const estadoSelects = document.querySelectorAll('.estado-select');

            estadoSelects.forEach(select => {
                select.addEventListener('change', function() {
                    const pedidoId = this.getAttribute('data-pedido-id');
                    const nuevoEstado = this.value;

                    fetch(`/pedidos/${pedidoId}/estado`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify({
                            estado: nuevoEstado
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Opcional: mostrar mensaje de éxito
                            console.log('Estado actualizado correctamente');
                        } else {
                            // Revertir el cambio si falló
                            this.value = this.getAttribute('data-original-value');
                            alert('Error al actualizar el estado');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        // Revertir el cambio
                        this.value = this.getAttribute('data-original-value');
                        alert('Error al actualizar el estado');
                    });
                });

                // Guardar el valor original
                select.setAttribute('data-original-value', select.value);
            });
        });
    </script>
@endsection