@extends('layouts.app')

@section('content')

<button onclick="openCreateModal()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Nuevo Pedido</button>

<table class="w-full mt-4">
    <thead>
        <tr class="border-b">
            <th class="text-left p-2">Cliente</th>
            <th class="text-left p-2">Total</th>
            <th class="text-left p-2">Estado</th>
            <th class="text-left p-2">Acciones</th>
        </tr>
    </thead>
@foreach($pedidos as $pedido)
<tr class="border-b">
    <td class="p-2">{{ $pedido->cliente }}</td>
    <td class="p-2">${{ $pedido->total }}</td>
    <td class="p-2">{{ $pedido->estado }}</td>

    <td class="p-2">
        <button onclick="openEditModal({{ $pedido->id }}, '{{ $pedido->cliente }}', '{{ $pedido->total }}', '{{ $pedido->estado }}')" class="text-blue-500 hover:text-blue-700">Editar</button>

        <form action="{{ route('pedidos.destroy', $pedido) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('¿Estás seguro de eliminar este pedido?')" class="text-red-500 hover:text-red-700 ml-2">Eliminar</button>
        </form>
    </td>
</tr>
@endforeach
</table>

<!-- Modal de creación -->
<div id="createModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-2xl rounded-2xl bg-white transform transition-all duration-300 scale-100">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Nuevo Pedido</h3>
                <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="createForm" action="{{ route('pedidos.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="create_cliente">
                        Cliente
                    </label>
                    <input type="text" id="create_cliente" name="cliente" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" placeholder="Nombre del cliente" required>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="create_total">
                        Total
                    </label>
                    <input type="number" step="0.01" id="create_total" name="total" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" placeholder="0.00" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="create_estado">
                        Estado
                    </label>
                    <select id="create_estado" name="estado" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" required>
                        <option value="pendiente">Pendiente</option>
                        <option value="aprobado">Aprobado</option>
                        <option value="desaprobado">Desaprobado</option>
                        <option value="enviado">Enviado</option>
                        <option value="entregado">Entregado</option>
                    </select>
                </div>

                <div class="flex items-center justify-end space-x-3">
                    <button type="button" onclick="closeCreateModal()" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition-colors duration-200">
                        Cancelar
                    </button>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        Crear Pedido
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de edición -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-2xl rounded-2xl bg-white transform transition-all duration-300 scale-100">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Editar Pedido</h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="editForm" action="" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="edit_cliente">
                        Cliente
                    </label>
                    <input type="text" id="edit_cliente" name="cliente" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" required>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="edit_total">
                        Total
                    </label>
                    <input type="number" step="0.01" id="edit_total" name="total" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="edit_estado">
                        Estado
                    </label>
                    <select id="edit_estado" name="estado" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" required>
                        <option value="pendiente">Pendiente</option>
                        <option value="aprobado">Aprobado</option>
                        <option value="desaprobado">Desaprobado</option>
                        <option value="enviado">Enviado</option>
                        <option value="entregado">Entregado</option>
                    </select>
                </div>

                <div class="flex items-center justify-end space-x-3">
                    <button type="button" onclick="closeEditModal()" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition-colors duration-200">
                        Cancelar
                    </button>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        Actualizar Pedido
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

<script>
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
    // Limpiar el formulario
    document.getElementById('createForm').reset();
}

function closeCreateModal() {
    document.getElementById('createModal').classList.add('hidden');
}

function openEditModal(id, cliente, total, estado) {
    document.getElementById('edit_cliente').value = cliente;
    document.getElementById('edit_total').value = total;
    document.getElementById('edit_estado').value = estado;
    document.getElementById('editForm').action = `/pedidos/${id}`;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

// Cerrar modales al hacer clic fuera
document.getElementById('createModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCreateModal();
    }
});

document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});
</script>