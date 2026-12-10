@extends('layouts.admin')
@section('title', 'Configurações da loja')
@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-4xl space-y-6">
    @csrf @method('PUT')

    <section class="card space-y-4 p-6">
        <h2 class="font-semibold">Identidade</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="store_name" label="Nome da loja" :value="$s['store_name']" required />
            <x-field name="store_tagline" label="Slogan" :value="$s['store_tagline']" />
        </div>
        <x-field name="store_mission" label="Missão (rodapé)" type="textarea" rows="2" :value="$s['store_mission']" />
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="flex items-center gap-4">
                @if ($logo = \App\Support\Media::url($s['logo']))<img src="{{ $logo }}" alt="" class="h-12 w-auto rounded border border-gray-200 p-1">@endif
                <x-field name="logo_file" label="Logo" type="file" accept="image/*" class="flex-1 [&_input]:p-2" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="label" for="color_primary">Cor principal</label><input id="color_primary" type="color" name="color_primary" value="{{ old('color_primary', $s['color_primary']) }}" class="h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"></div>
                <div><label class="label" for="color_secondary">Cor de destaque</label><input id="color_secondary" type="color" name="color_secondary" value="{{ old('color_secondary', $s['color_secondary']) }}" class="h-11 w-full cursor-pointer rounded-lg border border-gray-300 p-1"></div>
            </div>
        </div>
    </section>

    <section class="card space-y-4 p-6">
        <h2 class="font-semibold">Página inicial</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="topbar_1" label="Barra superior — frase 1" :value="$s['topbar_1']" />
            <x-field name="topbar_2" label="Barra superior — frase 2" :value="$s['topbar_2']" />
            <x-field name="promo_1" label="Letreiro — frase 1" :value="$s['promo_1']" />
            <x-field name="promo_2" label="Letreiro — frase 2" :value="$s['promo_2']" />
        </div>
        <x-field name="hero_title" label="Título do banner" :value="$s['hero_title']" />
        <x-field name="hero_subtitle" label="Subtítulo do banner" :value="$s['hero_subtitle']" />
        <div class="flex items-center gap-4">
            @if ($hero = \App\Support\Media::url($s['hero_image']))<img src="{{ $hero }}" alt="" class="h-16 w-28 rounded-lg object-cover">@endif
            <x-field name="hero_file" label="Imagem do banner" type="file" accept="image/*" class="flex-1 [&_input]:p-2" help="Recomendado: 1920×800px." />
        </div>
    </section>

    <section class="card space-y-4 p-6">
        <h2 class="font-semibold">Vendas e frete</h2>
        <div class="grid gap-4 sm:grid-cols-3">
            <x-field name="free_shipping_min" label="Frete grátis acima de (R$)" type="number" step="0.01" min="0" :value="$s['free_shipping_min']" required />
            <x-field name="shipping_flat" label="Frete fixo (R$)" type="number" step="0.01" min="0" :value="$s['shipping_flat']" required />
            <x-field name="pix_discount" label="Desconto no PIX (%)" type="number" step="0.5" min="0" max="50" :value="$s['pix_discount']" required />
        </div>
        <x-field name="pix_key" label="Chave PIX" :value="$s['pix_key']" help="Mostrada ao cliente após o pedido." />
    </section>

    <section class="card space-y-4 p-6">
        <h2 class="font-semibold">Contato</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="whatsapp_number" label="WhatsApp (com DDI e DDD)" :value="$s['whatsapp_number']" placeholder="5511999999999" />
            <x-field name="instagram_url" label="Instagram (URL)" type="url" :value="$s['instagram_url']" placeholder="https://instagram.com/sualoja" />
            <x-field name="contact_email" label="E-mail de atendimento" type="email" :value="$s['contact_email']" />
            <x-field name="cnpj" label="CNPJ" :value="$s['cnpj']" />
        </div>
    </section>

    <button class="btn-primary">Salvar configurações</button>
</form>
@endsection
