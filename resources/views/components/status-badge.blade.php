{{--
    Item status with the shared color scale, used on Lost & Found and on the admin Manage page.
    Selesai is the darkest green, the earlier steps get lighter, Dilaporkan stays plain.
    Usage: <x-status-badge :status="$item->status" />
--}}
@props(['status'])

@php
    $styles = [
        'resolved' => 'px-3 py-1 rounded-full bg-green-600 text-white',
        'claimed'  => 'px-3 py-1 rounded-full bg-green-300 text-green-900',
        'matched'  => 'px-3 py-1 rounded-full bg-green-100 text-green-800',
        'reported' => 'text-gray-700',
    ];
@endphp

<span {{ $attributes->class(['inline-block text-[0.9375rem] font-semibold', $styles[$status] ?? 'text-gray-700']) }}>
    {{ \App\Models\Item::STATUS_LABELS[$status] ?? $status }}
</span>
