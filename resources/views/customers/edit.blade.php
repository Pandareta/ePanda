@extends('layouts.app')

@section('content')

<form action="{{ route('customers.update', $customer) }}" method="POST">
@csrf
@method('PUT')

<input name="name" value="{{ $customer->name }}" required>
<input name="email" value="{{ $customer->email }}" type="email" required>
<input name="phone" value="{{ $customer->phone }}">
<input name="address" value="{{ $customer->address }}">

<button type="submit">Actualizar</button>
</form>

@endsection
