<p>Hi {{ $order->customer_name }},</p>
<p>Order <strong>{{ $order->order_number }}</strong> is now <strong>{{ strtoupper($statusLabel) }}</strong>.</p>
@if($statusLabel === 'approved')
<p>You can download your products from your dashboard.</p>
@else
<p>If you have questions, contact support.</p>
@endif
<p>— DigiVault</p>
