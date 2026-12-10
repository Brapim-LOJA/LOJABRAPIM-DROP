@extends('layouts.store')
@section('title', 'Criar nova senha')
@section('content')
@component('auth._card', ['heading' => 'Criar nova senha'])
    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" label="E-mail" type="email" :value="$email" autocomplete="email" required />
        <x-field name="password" label="Nova senha" type="password" autocomplete="new-password" required help="Mínimo de 8 caracteres." />
        <x-field name="password_confirmation" label="Confirmar nova senha" type="password" autocomplete="new-password" required />
        <button class="btn-primary w-full">Salvar nova senha</button>
    </form>
@endcomponent
@endsection
