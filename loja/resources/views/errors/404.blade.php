@extends('layouts.store')
@section('title', 'Página não encontrada')
@section('content')
<div class="container-store py-28 text-center">
    <p class="text-sm font-semibold tracking-widest text-gray-400 uppercase">Erro 404</p>
    <h1 class="mt-3 text-4xl font-bold tracking-tight">Página não encontrada</h1>
    <p class="mt-3 text-gray-600">O link pode estar quebrado ou o produto não está mais disponível.</p>
    <div class="mt-8 flex justify-center gap-3">
        <a href="{{ route('home') }}" class="btn-primary">Voltar ao início</a>
        <a href="{{ route('catalog') }}" class="btn-outline">Ver produtos</a>
    </div>
</div>
@endsection
