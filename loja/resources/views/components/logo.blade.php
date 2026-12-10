@props(['class' => 'h-9', 'invert' => false])
{{-- Logo padrão: casinha em traço fino + nome em Cormorant Garamond.
     Se um logo for enviado no painel (Configurações), ele é usado no lugar. --}}
@if ($uploaded = \App\Support\Media::url(setting('logo')))
    <img src="{{ $uploaded }}" alt="{{ setting('store_name') }}" {{ $attributes->merge(['class' => $class.' w-auto']) }}>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 '.($invert ? 'text-current' : 'text-gray-900')]) }}>
        <svg class="{{ $class }} w-auto shrink-0" viewBox="0 0 30 40" fill="none" stroke="currentColor" stroke-width="0.9" stroke-linejoin="round" aria-hidden="true">
            <path d="M2 39V14L11 3.5L20 14" opacity=".55" />
            <path d="M9 39V17.5L18 7L27 17.5V39Z" />
            <path d="M15.5 39V30H21V39" />
        </svg>
        <span class="font-logo text-[1.8em] leading-none font-bold tracking-tight">{{ setting('store_name') }}</span>
    </span>
@endif
