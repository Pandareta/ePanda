@extends('layouts.app')

@section('content')

<form action="{{ route('users.store') }}" method="POST">
@csrf

<input name="name" placeholder="Nombre" required>
<input name="email" placeholder="Email" type="email" required>
<input name="password" placeholder="Contraseña" type="password" required>

<button type="submit">Guardar</button>
</form>

@endsection
