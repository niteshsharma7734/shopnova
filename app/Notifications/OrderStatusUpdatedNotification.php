<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Order $order,
        public string $headline = 'Order Update',
        public ?string $note = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject("[SHOPNOVA] {$this->headline} — {$this->order->order_number}")
            ->greeting("Hello {$this->order->shipping_name},")
            ->line("Order #{$this->order->order_number} is currently: {$this->order->status_label}.")
            ->line("Payment Status: ".ucfirst($this->order->payment_status).' | Total: ₹'.number_format((float) $this->order->total, 2));

        if ($this->note) {
            $mail->line($this->note);
        }

        return $mail
            ->action('Track Order', url('/orders/'.$this->order->order_number.'/track'))
            ->line('Thank you for shopping with SHOPNOVA.');
    }
}
