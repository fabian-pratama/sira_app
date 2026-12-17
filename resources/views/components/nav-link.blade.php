@props(['href', 'active' => false])

<a href="{{ $href }}"
   {{ $attributes->class([
       'whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium',
       'bg-emerald-50 text-emerald-700' => $active,
       'text-slate-600 hover:bg-slate-100' => ! $active,
   ]) }}>
    {{ $slot }}
</a>