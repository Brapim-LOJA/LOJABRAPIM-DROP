<?php

use App\Models\Setting;

if (! function_exists('brl')) {
    function brl(float|int|string|null $value): string
    {
        return 'R$ '.number_format((float) $value, 2, ',', '.');
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('whatsapp_link')) {
    function whatsapp_link(?string $message = null): ?string
    {
        $number = preg_replace('/\D/', '', (string) setting('whatsapp_number'));

        if (! $number) {
            return null;
        }

        return 'https://wa.me/'.$number.($message ? '?text='.rawurlencode($message) : '');
    }
}

if (! function_exists('contrast_text')) {
    /** Preto ou branco, o que tiver mais contraste com o fundo. */
    function contrast_text(?string $hex): string
    {
        if (! $hex || ! preg_match('/^#[0-9A-Fa-f]{6}$/', $hex)) {
            return '#ffffff';
        }

        $lum = 0;
        foreach ([[1, 0.2126], [3, 0.7152], [5, 0.0722]] as [$i, $w]) {
            $c = hexdec(substr($hex, $i, 2)) / 255;
            $lum += $w * ($c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4);
        }

        return $lum > 0.5 ? '#111111' : '#ffffff';
    }
}
