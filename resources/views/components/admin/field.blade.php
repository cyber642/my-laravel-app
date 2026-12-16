@props(['name', 'label', 'type' => 'text', 'wide' => false, 'live' => false])

<div @class(['min-w-0', 'sm:col-span-2' => $wide])>
    <label for="{{ $name }}" class="mb-2 block text-sm font-medium text-slate-700">{{ $label }}</label>
    @php($style = 'block w-full min-w-0 rounded-lg border-slate-300 py-2.5 text-sm focus:border-teal-600 focus:ring-teal-600')
    @if($type === 'select')
        <select id="{{ $name }}" wire:model{{ $live ? '.live' : '' }}="form.{{ $name }}" class="{{ $style }}">{{ $slot }}</select>
    @elseif($type === 'textarea')
        <textarea id="{{ $name }}" wire:model{{ $live ? '.live' : '' }}="form.{{ $name }}" class="{{ $style }}" rows="4"></textarea>
    @else
        <input id="{{ $name }}" wire:model{{ $live ? '.live' : '' }}="form.{{ $name }}" type="{{ $type }}" class="{{ $style }}" {{ $attributes }}>
    @endif
    @error('form.'.$name)
        <p class="mt-1 text-sm text-rose-700" role="alert">{{ $message }}</p>
    @enderror
</div>
