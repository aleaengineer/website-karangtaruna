@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-accent bg-accent/10 border border-accent/30 rounded-lg px-4 py-3']) }}>
        {{ $status }}
    </div>
@endif
