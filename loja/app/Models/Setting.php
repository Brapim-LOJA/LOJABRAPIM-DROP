<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Configurações da loja em chave/valor (equivalente à coleção EcomHome do Wix).
 */
class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'store_name' => 'Brapim',
        'store_tagline' => 'Qualidade que chega até você',
        'store_mission' => 'Levar produtos de qualidade com preço justo e entrega para todo o Brasil.',
        'logo' => null,
        'color_primary' => '#111827',
        'color_secondary' => '#F59E0B',
        'topbar_1' => 'Frete grátis para todo o Brasil acima de R$ 199',
        'topbar_2' => 'Parcele em até 12x sem juros',
        'promo_1' => '5% de desconto no PIX',
        'promo_2' => 'Compra 100% segura',
        'hero_title' => 'Novidades que você vai amar',
        'hero_subtitle' => 'Produtos selecionados, preço justo e entrega rápida para todo o Brasil.',
        'hero_image' => null,
        'instagram_url' => null,
        'whatsapp_number' => null,
        'contact_email' => null,
        'cnpj' => null,
        'free_shipping_min' => '199',
        'shipping_flat' => '19.90',
        'pix_discount' => '5',
        'pix_key' => null,
    ];

    public static function all_cached(): array
    {
        return Cache::rememberForever('settings', function () {
            $stored = static::query()->pluck('value', 'key')->all();

            return array_merge(self::DEFAULTS, array_filter($stored, fn ($v) => $v !== null && $v !== ''));
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::all_cached()[$key] ?? $default;
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget('settings');
    }
}
