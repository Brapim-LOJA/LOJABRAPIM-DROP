@extends('layouts.admin')
@section('title', $product->exists ? 'Editar produto' : 'Novo produto')
@section('content')
<form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <div class="space-y-6 xl:col-span-2">
        <section class="card space-y-4 p-6">
            <x-field name="name" label="Nome do produto" :value="$product->name" required />
            <x-field name="short_description" label="Resumo" type="textarea" rows="2" :value="$product->short_description" help="Aparece perto do preço e no Google." />
            <x-field name="description" label="Descrição completa" type="textarea" rows="8" :value="$product->description" />
        </section>

        <section class="card space-y-4 p-6">
            <h2 class="font-semibold">Imagens</h2>
            <div class="flex items-start gap-4">
                <img src="{{ $product->image_url }}" alt="" class="size-24 rounded-xl border border-gray-200 object-cover">
                <div class="flex-1 space-y-3">
                    <x-field name="image_file" label="Imagem principal" type="file" accept="image/*" class="[&_input]:p-2" />
                    <x-field name="image_url" label="…ou URL / caminho da imagem" placeholder="https://… ou /fotos/produtos/nome.jpg" help="Link do fornecedor ou foto da pasta public/fotos/produtos." />
                </div>
            </div>
            @if ($product->gallery)
                <div>
                    <p class="label">Galeria (marque para remover)</p>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($product->gallery as $path)
                            <label class="relative cursor-pointer">
                                <img src="{{ \App\Support\Media::url($path) }}" alt="" class="size-20 rounded-lg object-cover">
                                <input type="checkbox" name="remove_gallery[]" value="{{ $path }}" class="absolute top-1 right-1 size-4">
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
            <div>
                <label for="gallery_files" class="label">Adicionar fotos à galeria</label>
                <input id="gallery_files" name="gallery_files[]" type="file" accept="image/*" multiple class="input p-2">
                @error('gallery_files.*')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="card space-y-4 p-6">
            <h2 class="font-semibold">Publicação</h2>
            <div class="flex flex-col gap-2">
                <x-checkbox name="is_active" label="Visível na loja" :checked="$product->is_active" />
                <x-checkbox name="is_featured" label="Destaque na página inicial" :checked="$product->is_featured" />
            </div>
            <div>
                <label for="category_id" class="label">Categoria</label>
                <select id="category_id" name="category_id" class="input">
                    <option value="">Sem categoria</option>
                    @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <x-field name="slug" label="Endereço (slug)" :value="$product->slug" help="Deixe vazio para gerar a partir do nome." />
        </section>

        <section class="card space-y-4 p-6">
            <h2 class="font-semibold">Preço e estoque</h2>
            <div class="grid grid-cols-2 gap-4">
                <x-field name="price" label="Preço (R$)" type="number" step="0.01" min="0" :value="$product->price" required />
                <x-field name="compare_at_price" label="Preço “de” (R$)" type="number" step="0.01" min="0" :value="$product->compare_at_price" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <x-field name="stock" label="Estoque" type="number" min="0" :value="$product->stock ?? 0" required />
                <x-field name="sku" label="SKU" :value="$product->sku" />
            </div>
        </section>

        <div class="flex gap-3">
            <button class="btn-primary flex-1">Salvar produto</button>
            <a href="{{ route('admin.products.index') }}" class="btn-outline">Cancelar</a>
        </div>
    </div>
</form>

@if ($product->exists)
    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Excluir este produto? Esta ação não pode ser desfeita." class="mt-8">
        @csrf @method('DELETE')
        <button class="text-sm font-medium text-red-600 hover:underline">Excluir produto</button>
    </form>
@endif
@endsection
