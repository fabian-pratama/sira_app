@props(['eyebrow' => null, 'title', 'subtitle' => null, 'center' => true, 'dark' => false])

<div {{ $attributes->class(['max-w-2xl reveal', 'mx-auto text-center' => $center]) }}>
    @if ($eyebrow)
        <p class="text-sm font-semibold uppercase tracking-widest {{ $dark ? 'text-amber-300' : 'text-emerald-700' }}">
            {{ $eyebrow }}
        </p>
    @endif
    <h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl {{ $dark ? 'text-white' : 'text-stone-900' }}">
        {{ $title }}
    </h2>
    @if ($subtitle)
        <p class="mt-4 text-base leading-relaxed sm:text-lg {{ $dark ? 'text-emerald-100/80' : 'text-stone-600' }}">
            {{ $subtitle }}
        </p>
    @endif
</div>