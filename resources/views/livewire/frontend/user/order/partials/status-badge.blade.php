@php
/** Order::status is the OrderStatus enum: label, colour and icon all come from it. */
$currentStatus = [
    'label' => $order->status->label(),
    'class' => 'badge-' . $order->status->color(),
    'icon'  => $order->status->icon(),
];
@endphp

<span class="badge {{ $currentStatus['class'] }} px-3 py-2 br-10 d-inline-flex align-items-center font-weight-bold shadow-sm" style="min-width: 100px; justify-content: center;">
    <i class="fas {{ $currentStatus['icon'] }} mr-2"></i>
    {{ $currentStatus['label'] }}
</span>
