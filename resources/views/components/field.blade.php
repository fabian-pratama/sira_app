@props(['name', 'label', 'type' => 'text', 'value' => null, 'help' => null])

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>

    <input id="{{ $name }}"
           name="{{ $name }}"
           type="{{ $type }}"
           @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
           {{ $attributes->class([
               'block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
               'border-slate-300 focus:ring-emerald-500' => ! $errors->has($name),
               'border-red-400 focus:ring-red-400' => $errors->has($name),
           ]) }}>

    @if ($help && ! $errors->has($name))
        <p class="mt-1 text-xs text-slate-500">{{ $help }}</p>
    @endif

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>