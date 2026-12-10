@extends('layouts.admin')
@section('title', $testimonial->exists ? 'Editar depoimento' : 'Novo depoimento')
@section('content')
<form method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="card max-w-2xl space-y-4 p-6">
    @csrf
    @if ($testimonial->exists) @method('PUT') @endif
    <div class="grid gap-4 sm:grid-cols-2">
        <x-field name="name" label="Nome do cliente" :value="$testimonial->name" required />
        <x-field name="city" label="Cidade/UF" :value="$testimonial->city" />
    </div>
    <div>
        <label for="rating" class="label">Nota</label>
        <select id="rating" name="rating" class="input w-40">
            @for ($i = 5; $i >= 1; $i--)<option value="{{ $i }}" @selected(old('rating', $testimonial->rating) == $i)>{{ $i }} {{ Str::plural('estrela', $i) }}</option>@endfor
        </select>
    </div>
    <x-field name="text" label="Depoimento" type="textarea" rows="4" :value="$testimonial->text" required />
    <x-checkbox name="is_active" label="Mostrar na página inicial" :checked="$testimonial->is_active" />
    <div class="flex gap-3 pt-2">
        <button class="btn-primary">Salvar</button>
        <a href="{{ route('admin.testimonials.index') }}" class="btn-outline">Cancelar</a>
    </div>
</form>
@endsection
