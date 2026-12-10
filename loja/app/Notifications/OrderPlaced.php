<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPlaced extends Notification
{
    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order->loadMissing('items');

        $mail = (new MailMessage)
            ->subject("Pedido #{$order->number} recebido - ".setting('store_name'))
            ->greeting('Olá, '.strtok($order->customer_name, ' ').'!')
            ->line("Recebemos seu pedido **#{$order->number}**. Confira o resumo:");

        foreach ($order->items as $item) {
            $mail->line("{$item->quantity}× {$item->name} — ".brl($item->total));
        }

        $mail->line('**Total: '.brl($order->total).'** ('.$order->payment_method->label().')');

        if ($order->payment_method->value === 'pix' && setting('pix_key')) {
            $mail->line('Chave PIX para pagamento: **'.setting('pix_key').'**');
        }

        return $mail
            ->line('Entrega: '.$order->fullAddress())
            ->salutation('Obrigado por comprar com a gente! — '.setting('store_name'));
    }
}
