@extends('layout')
@section('title', 'Tu perfil')
@section('content')
    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('put')
        <label>Nombre <input name="name" value="{{ old('name', $user->name) }}"></label>
        <label>Correo <input type="email" name="email" value="{{ old('email', $user->email) }}"></label>
        <button>Guardar</button>
    </form>
@endsection
