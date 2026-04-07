<form action="{{ route('pedidos.store') }}" method="POST">
@csrf

<input name="cliente" placeholder="Cliente">
<input name="total" placeholder="Total">
<input name="estado" placeholder="Estado">

<button type="submit">Guardar</button>
</form>