@props(['inline' => false])

@php
    $copyright = config('branding.footer.copyright') ?: ('© ' . date('Y') . ' ' . config('branding.name'));
    $showCredits = (bool) config('branding.footer.show_credits', true);
    $creditText = trim((string) config('branding.footer.credit_text', ''));
    $creditUrl = trim((string) config('branding.footer.credit_url', ''));
    $secondaryText = trim((string) config('branding.footer.secondary_credit_text', ''));
    $secondaryUrl = trim((string) config('branding.footer.secondary_credit_url', ''));
    $poweredBy = trim((string) config('branding.powered_by', ''));
@endphp

@if($inline)
    <div {{ $attributes->merge(['style' => 'font-size: 11px; color: #475569;']) }}>
        {{ $copyright }}
        @if($showCredits && $creditText !== '')
            &middot;
            @if($creditUrl !== '')
                <a href="{{ $creditUrl }}" style="color: #1e3a5f;">{{ $creditText }}</a>
            @else
                {{ $creditText }}
            @endif
        @endif
        @if($showCredits && $secondaryText !== '')
            &middot;
            @if($secondaryUrl !== '')
                <a href="{{ $secondaryUrl }}" style="color: #1e3a5f;">{{ $secondaryText }}</a>
            @else
                {{ $secondaryText }}
            @endif
        @endif
        @if($poweredBy !== '')
            &middot; {{ $poweredBy }}
        @endif
    </div>
@else
    <footer {{ $attributes->merge(['class' => 'text-center text-muted small py-3']) }} style="font-size: 0.75rem;">
        <span class="fw-semibold">{{ $copyright }}</span>
        @if($showCredits && $creditText !== '')
            &middot;
            @if($creditUrl !== '')
                <a href="{{ $creditUrl }}" target="_blank" rel="noopener" class="text-decoration-none">{{ $creditText }}</a>
            @else
                {{ $creditText }}
            @endif
        @endif
        @if($showCredits && $secondaryText !== '')
            &middot;
            @if($secondaryUrl !== '')
                <a href="{{ $secondaryUrl }}" target="_blank" rel="noopener" class="text-decoration-none">{{ $secondaryText }}</a>
            @else
                {{ $secondaryText }}
            @endif
        @endif
    </footer>
@endif
