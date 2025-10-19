@props(['icon' => 'home', 'label' => '', 'active' => false])

<a {{ $attributes->merge([
    'class' => 'flex items-center px-3 py-2 text-sm font-medium rounded-lg transition ' .
        ($active
            ? 'bg-blue-50 text-blue-600'
            : 'text-gray-600 hover:text-blue-600 hover:bg-blue-50')
]) }}>
    <x-dynamic-component :component="'heroicon-o-' . $icon" class="w-5 h-5 mr-3" />
    {{ $label }}
</a>
