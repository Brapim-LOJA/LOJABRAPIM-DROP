@extends('layouts.store')
@section('title', 'Acesso restrito')
@section('content')
<div class="container-store py-28 text-center">
    <p class="text-sm font-semibold tracking-widest text-gray-400 uppercase">Erro 403</p>
    <h1 class="mt-3 text-4xl font-bold tracking-tight">Acesso restrito</h1>
    <p class="mt-3 text-gray-600">Você não tem permissão para ver esta página.</p>
    <a href="{{ route('home') }}" class="btn-primary mt-8">Voltar ao início</a>
</div>
@endsection
