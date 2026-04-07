@extends('layouts.app')

@section('content')

<form action="{{ route('users.update', $user) }}" method="POST">
@csrf
@method('PUT')

<input name="name" value="{{ $user->name }}" required>
<input name="email" value="{{ $user->email }}" type="email" required>
<input name="password" placeholder="Dejar en blanco para no cambiar" type="password">

<button type="submit">Actualizar</button>
</form>

@endsection
