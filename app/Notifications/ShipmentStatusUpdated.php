<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ShipmentStatusUpdated extends Notification
{
    use Queueable;

    protected $shipment;

    public function __construct($shipment)
    {
        $this->shipment = $shipment;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Shipment Status Updated: ' . $this->shipment->tracking_number)
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('Your shipment status has been updated to: ' . strtoupper($this->shipment->status))
                    ->action('Track Shipment', route('tracking.show', ['tracking_number' => $this->shipment->tracking_number]))
                    ->line('Thank you for choosing our courier service!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
