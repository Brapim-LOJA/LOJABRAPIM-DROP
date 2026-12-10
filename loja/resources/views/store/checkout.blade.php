@extends('layouts.store')

@section('title', 'Finalizar compra')

@section('content')
<div class="container-store py-10">
    <h1 class="text-3xl font-bold tracking-tight">Finalizar compra</h1>
    @guest
        <p class="mt-2 text-sm text-gray-600">Já tem conta? <a href="{{ route('login') }}" class="font-semibold underline">Entre</a> para acompanhar seus pedidos.</p>
    @endguest

    @error('cart')
        <div class="mt-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">{{ $message }} <a href="{{ route('cart.index') }}" class="font-semibold underline">Ir para o carrinho</a></div>
    @enderror

    <form method="POST" action="{{ route('checkout.store') }}" data-checkout class="mt-8 grid gap-10 lg:grid-cols-3">
        @csrf
        <div class="space-y-8 lg:col-span-2">
            <section class="card p-6">
                <h2 class="flex items-center gap-2 text-lg font-semibold"><span class="grid size-7 place-items-center rounded-full bg-brand text-xs text-on-brand">1</span> Seus dados</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <x-field name="customer_name" label="Nome completo" :value="$user?->name" autocomplete="name" required class="sm:col-span-2" />
                    <x-field name="customer_email" label="E-mail" type="email" :value="$user?->email" autocomplete="email" required />
                    <x-field name="customer_phone" label="Celular / WhatsApp" :value="$user?->phone" data-mask="phone" inputmode="tel" autocomplete="tel" placeholder="(00) 00000-0000" required />
                    <x-field name="customer_document" label="CPF" data-mask="cpf" inputmode="numeric" placeholder="000.000.000-00" required help="Necessário para a nota fiscal." />
                </div>
            </section>

            <section class="card p-6">
                <h2 class="flex items-center gap-2 text-lg font-semibold"><span class="grid size-7 place-items-center rounded-full bg-brand text-xs text-on-brand">2</span> Endereço de entrega</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-6">
                    <x-field name="zip" label="CEP" data-mask="cep" data-cep inputmode="numeric" autocomplete="postal-code" placeholder="00000-000" required class="sm:col-span-2" help="Preenchemos o endereço para você." />
                    <x-field name="street" label="Endereço" autocomplete="address-line1" required class="sm:col-span-4" />
                    <x-field name="address_number" label="Número" required class="sm:col-span-2" />
                    <x-field name="complement" label="Complemento" placeholder="Apto, bloco… (opcional)" class="sm:col-span-4" />
                    <x-field name="district" label="Bairro" required class="sm:col-span-2" />
                    <x-field name="city" label="Cidade" autocomplete="address-level2" required class="sm:col-span-3" />
                    <x-field name="state" label="UF" maxlength="2" autocomplete="address-level1" required class="sm:col-span-1" />
                </div>
            </section>

            <section class="card p-6">
                <h2 class="flex items-center gap-2 text-lg font-semibold"><span class="grid size-7 place-items-center rounded-full bg-brand text-xs text-on-brand">3</span> Pagamento</h2>
                <div class="mt-5 grid gap-3 sm:grid-cols-3">
                    @foreach ($methods as $method)
                        <label class="relative flex cursor-pointer flex-col rounded-xl border border-gray-300 p-4 has-[:checked]:border-brand has-[:checked]:ring-2 has-[:checked]:ring-brand/20">
                            <input type="radio" name="payment_method" value="{{ $method->value }}" class="sr-only" @checked(old('payment_method', 'pix') === $method->value)>
                            <span class="font-semibold">{{ $method->label() }}</span>
                            <span class="mt-1 text-xs text-gray-500">
                                @switch($method)
                                    @case(\App\Enums\PaymentMethod::Pix) {{ setting('pix_discount') }}% de desconto, aprovação imediata @break
                                    @case(\App\Enums\PaymentMethod::CreditCard) Até 12x sem juros @break
                                    @default Vence em 3 dias úteis
                                @endswitch
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('payment_method')<p class="field-error">{{ $message }}</p>@enderror
                <x-field name="notes" label="Observações (opcional)" type="textarea" rows="2" class="mt-5" />
            </section>
        </div>

        <aside class="h-fit rounded-2xl bg-gray-50 p-6 lg:sticky lg:top-32">
            <h2 class="text-lg font-semibold">Resumo</h2>
            <ul class="mt-5 space-y-4">
                @foreach ($cart->items() as $item)
                    <li class="flex gap-3 text-sm">
                        <div class="relative size-14 shrink-0 overflow-hidden rounded-lg bg-white">
                            <img src="{{ $item->product->image_url }}" alt="" class="size-full object-cover">
                            <span class="absolute -top-1.5 -right-1.5 grid size-5 place-items-center rounded-full bg-gray-700 text-[10px] font-bold text-white">{{ $item->quantity }}</span>
                        </div>
                        <p class="flex-1 font-medium">{{ $item->product->name }}</p>
                        <p>{{ brl($item->total) }}</p>
                    </li>
                @endforeach
            </ul>
            <dl class="mt-6 space-y-3 border-t border-gray-200 pt-4 text-sm">
                <div class="flex justify-between"><dt class="text-gray-600">Subtotal</dt><dd>{{ brl($cart->subtotal()) }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-600">Frete</dt><dd>{{ $cart->shipping() ? brl($cart->shipping()) : 'Grátis' }}</dd></div>
                @php($pix = \App\Enums\PaymentMethod::Pix)
                <div data-show-for="pix" class="flex justify-between text-emerald-700"><dt>Desconto PIX</dt><dd>- {{ brl($cart->discount($pix)) }}</dd></div>
                @foreach ($methods as $method)
                    <div data-show-for="{{ $method->value }}" class="hidden flex justify-between border-t border-gray-200 pt-3 text-base font-semibold"><dt>Total</dt><dd>{{ brl($cart->total($method)) }}</dd></div>
                @endforeach
            </dl>
            <button class="btn-accent mt-6 w-full py-3.5 text-base">Confirmar pedido</button>
            <p class="mt-4 text-center text-xs text-gray-500">Ao confirmar, você concorda com nossa política de trocas e privacidade.</p>
        </aside>
    </form>
</div>
@endsection
