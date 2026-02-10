@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm font-medium text-emerald-800']) }}>
        {{ $status }}
    </div>
@endif
