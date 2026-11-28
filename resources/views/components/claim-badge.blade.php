{{--
    Claim status pill: Menunggu (orange), Disetujui (green), Ditolak (red).
    Usage: <x-claim-badge :status="$claim->status" />
--}}
@props(['status'])

@php
    $styles = [
        'pending'  => 'bg-orange-50 text-orange-700 border-orange-200',
        'approved' => 'bg-green-50 text-green-700 border-green-200',
        'rejected' => 'bg-red-50 text-red-700 border-red-200',
    ];
@endphp

<span {{ $attributes->class([
    'inline-block shrink-0 px-3 py-1 rounded-full border text-[0.875rem] font-semibold',
    $styles[$status] ?? 'bg-gray-50 text-gray-700 border-gray-200',
]) }}>
    {{ \App\Models\Claim::STATUS_LABELS[$status] ?? $status }}
</span>
