@extends('layouts.store')
@section('title', 'Esqueci minha senha')
@section('content')
@component('auth._card', ['heading' => 'Redefinir senha', 'sub' => 'Informe seu e-mail e enviaremos um link para criar uma nova senha.'])
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-field name="email" label="E-mail" type="email" autocomplete="email" required autofocus />
        <button class="btn-primary w-full">Enviar link</button>
        <p class="text-center text-sm"><a href="{{ route('login') }}" class="hover:underline">Voltar para o login</a></p>
    </form>
@endcomponent
@endsection
