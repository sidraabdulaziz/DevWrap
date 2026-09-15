<?php
namespace App\Mail;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable
{
    use Queueable, SerializesModels;
    public function __construct(public Order $order, public string $statusLabel) {}
    public function build()
    {
        $sub = $this->statusLabel === 'approved'
            ? 'Order approved — downloads ready'
            : 'Order update — '.$this->order->order_number;
        return $this->subject($sub.' — DigiVault')->view('emails.order-status');
    }
}
