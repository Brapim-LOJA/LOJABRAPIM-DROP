@extends('layouts.admin')
@section('title', $category->exists ? 'Editar categoria' : 'Nova categoria')
@section('content')
<form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data" class="card max-w-2xl space-y-4 p-6">
    @csrf
    @if ($category->exists) @method('PUT') @endif
    <x-field name="name" label="Nome" :value="$category->name" required />
    <div class="grid grid-cols-2 gap-4">
        <x-field name="slug" label="Endereço (slug)" :value="$category->slug" help="Vazio = gerado pelo nome." />
        <x-field name="position" label="Ordem no menu" type="number" min="0" :value="$category->position ?? 0" />
    </div>
    <x-field name="description" label="Descrição" type="textarea" rows="3" :value="$category->description" />
    <div class="flex items-center gap-4">
        @if ($category->image_url)<img src="{{ $category->image_url }}" alt="" class="size-20 rounded-xl object-cover">@endif
        <x-field name="image_file" label="Imagem" type="file" accept="image/*" class="flex-1 [&_input]:p-2" />
    </div>
    <x-checkbox name="is_active" label="Visível na loja" :checked="$category->is_active" />
    <div class="flex gap-3 pt-2">
        <button class="btn-primary">Salvar</button>
        <a href="{{ route('admin.categories.index') }}" class="btn-outline">Cancelar</a>
    </div>
</form>
@endsection
