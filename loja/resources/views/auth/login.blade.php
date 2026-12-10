@extends('layouts.store')
@section('title', 'Entrar')
@section('content')
@component('auth._card', ['heading' => 'Entrar na sua conta', 'sub' => 'Não tem conta? <a href="'.route('register').'" class="font-semibold underline">Cadastre-se</a>'])
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <x-field name="email" label="E-mail" type="email" autocomplete="email" required autofocus />
        <x-field name="password" label="Senha" type="password" autocomplete="current-password" required />
        <div class="flex items-center justify-between">
            <x-checkbox name="remember" label="Lembrar de mim" />
            <a href="{{ route('password.request') }}" class="text-sm font-medium hover:underline">Esqueci a senha</a>
        </div>
        <button class="btn-primary w-full">Entrar</button>
    </form>
@endcomponent
@endsection
