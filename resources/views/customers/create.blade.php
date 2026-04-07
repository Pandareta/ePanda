@extends('layouts.app')

@section('content')

<form action="{{ route('customers.store') }}" method="POST">
@csrf

<input name="name" placeholder="Nombre" required>
<input name="email" placeholder="Email" type="email" required>
<input name="phone" placeholder="Teléfono">
<input name="address" placeholder="Dirección">

<button type="submit">Guardar</button>
</form>

@endsection
