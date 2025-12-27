@props(['align' => 'end'])

@php
$alignmentClass = match ($align) {
    'left' => 'dropdown-menu-start',
    'right', 'end' => 'dropdown-menu-end',
    default => 'dropdown-menu-end',
};
@endphp

<div class="dropdown">
    <div data-bs-toggle="dropdown" aria-expanded="false">
        {{ $trigger }}
    </div>

    <ul class="dropdown-menu {{ $alignmentClass }}">
        {{ $content }}
    </ul>
</div>
