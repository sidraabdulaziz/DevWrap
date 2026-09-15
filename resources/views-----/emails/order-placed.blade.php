<p>Hi {{ $order->customer_name }},</p>
<p>We received your order <strong>{{ $order->order_number }}</strong>.</p>
<p>Amount: <strong>Rs. {{ number_format($order->amount,0) }}</strong></p>
<p>Status: <strong>Pending verification</strong>. You will get another email when admin approves your payment.</p>
<p>— DigiVault</p>
