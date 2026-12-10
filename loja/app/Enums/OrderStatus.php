<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Canceled = 'canceled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Aguardando pagamento',
            self::Paid => 'Pagamento aprovado',
            self::Shipped => 'Enviado',
            self::Delivered => 'Entregue',
            self::Canceled => 'Cancelado',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-800',
            self::Paid => 'bg-blue-100 text-blue-800',
            self::Shipped => 'bg-indigo-100 text-indigo-800',
            self::Delivered => 'bg-emerald-100 text-emerald-800',
            self::Canceled => 'bg-red-100 text-red-800',
        };
    }
}
