@extends('account._layout')
@section('title', 'Dados da conta')
@section('account')
<div class="space-y-8">
    <form method="POST" action="{{ route('account.update') }}" class="card space-y-4 p-6">
        @csrf @method('PUT')
        <h2 class="text-lg font-semibold">Dados pessoais</h2>
        <x-field name="name" label="Nome completo" :value="$user->name" required />
        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="email" label="E-mail" type="email" :value="$user->email" required />
            <x-field name="phone" label="Celular" :value="$user->phone" data-mask="phone" />
        </div>
        <button class="btn-primary">Salvar</button>
    </form>

    <form method="POST" action="{{ route('account.password') }}" class="card space-y-4 p-6">
        @csrf @method('PUT')
        <h2 class="text-lg font-semibold">Alterar senha</h2>
        <x-field name="current_password" label="Senha atual" type="password" autocomplete="current-password" required />
        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="password" label="Nova senha" type="password" autocomplete="new-password" required />
            <x-field name="password_confirmation" label="Confirmar nova senha" type="password" autocomplete="new-password" required />
        </div>
        <button class="btn-primary">Alterar senha</button>
    </form>
</div>
@endsection
