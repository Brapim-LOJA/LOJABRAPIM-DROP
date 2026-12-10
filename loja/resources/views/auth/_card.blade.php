<div class="container-store flex justify-center py-16">
    <div class="w-full max-w-md">
        <h1 class="text-center text-2xl font-bold tracking-tight">{{ $heading }}</h1>
        @isset($sub)<p class="mt-2 text-center text-sm text-gray-600">{!! $sub !!}</p>@endisset
        <div class="card mt-8 p-6 sm:p-8">{{ $slot }}</div>
    </div>
</div>
