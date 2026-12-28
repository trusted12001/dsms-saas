@props(['type' => 'button'])
<button type="{{ $type }}" {{ $attributes->class(['rounded-md font-semibold']) }}>{{ $slot }}</button>
