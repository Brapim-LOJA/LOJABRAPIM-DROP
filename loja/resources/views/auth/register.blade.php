@extends('layouts.store')
@section('title', 'Criar conta')
@section('content')
@component('auth._card', ['heading' => 'Criar sua conta', 'sub' => 'Já tem conta? <a href="'.route('login').'" class="font-semibold underline">Entrar</a>'])
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <x-field name="name" label="Nome completo" autocomplete="name" required autofocus />
        <x-field name="email" label="E-mail" type="email" autocomplete="email" required />
        <x-field name="phone" label="Celular (opcional)" data-mask="phone" inputmode="tel" autocomplete="tel" />
        <x-field name="password" label="Senha" type="password" autocomplete="new-password" required help="Mínimo de 8 caracteres." />
        <x-field name="password_confirmation" label="Confirmar senha" type="password" autocomplete="new-password" required />
        <button class="btn-primary w-full">Criar conta</button>
    </form>
@endcomponent
@endsection
