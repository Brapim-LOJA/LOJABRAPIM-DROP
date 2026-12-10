@extends('layouts.admin')
@section('title', 'Depoimentos')
@section('actions')<a href="{{ route('admin.testimonials.create') }}" class="btn-primary btn-sm"><x-icon name="plus" class="size-4" /> Novo depoimento</a>@endsection
@section('content')
<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    @forelse ($testimonials as $t)
        <div class="card flex flex-col p-5 {{ $t->is_active ? '' : 'opacity-60' }}">
            <div class="flex items-center justify-between"><x-stars :rating="$t->rating" />@unless ($t->is_active)<span class="badge bg-gray-100 text-gray-600">Oculto</span>@endunless</div>
            <p class="mt-3 flex-1 text-sm text-gray-700">“{{ Str::limit($t->text, 180) }}”</p>
            <p class="mt-3 text-sm font-semibold">{{ $t->name }} <span class="font-normal text-gray-500">{{ $t->city }}</span></p>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn-outline btn-sm">Editar</a>
                <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" data-confirm="Excluir este depoimento?">@csrf @method('DELETE')<button class="btn-ghost btn-sm text-red-600">Excluir</button></form>
            </div>
        </div>
    @empty
        <p class="text-gray-500">Nenhum depoimento ainda.</p>
    @endforelse
</div>
<div class="mt-6">{{ $testimonials->links() }}</div>
@endsection
