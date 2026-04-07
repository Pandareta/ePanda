<form action="{{ route('pedidos.update', $pedido) }}" method="POST">
@csrf
@method('PUT')

<input name="cliente" value="{{ $pedido->cliente }}">
<input name="total" value="{{ $pedido->total }}">
<input name="estado" value="{{ $pedido->estado }}">

<button type="submit">Actualizar</button>
</form>