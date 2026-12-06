<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to SHOPNOVA — Everything You Love, All in One Place!')
            ->greeting("Hi {$notifiable->name},")
            ->line('Thank you for joining SHOPNOVA! Explore curated electronics, fashion, home & kitchen essentials, beauty, and more.')
            ->line('Use coupon code NOVA10 at checkout for 10% off orders above ₹1,499.')
            ->action('Start Shopping', url('/shop'))
            ->line('Happy shopping with SHOPNOVA!');
    }
}
