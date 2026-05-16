@props([
    'type'     => 'submit',
    'loading'  => '',    // tên biến Alpine loading state
    'loadText' => 'Đang xử lý...',
    'full'     => true,
])

<button
    type="{{ $type }}"
    @if($loading) :disabled="{{ $loading }}" @endif
    {{ $attributes->merge([
        'class' => ($full ? 'w-full' : '') . '
            relative flex items-center justify-center gap-2.5
            px-6 py-3.5 rounded-2xl
            font-bold text-sm text-[#080810]
            transition-all duration-200
            hover:opacity-90 hover:-translate-y-0.5 active:translate-y-0
            disabled:opacity-50 disabled:cursor-not-allowed disabled:translate-y-0
            focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-transparent'
    ]) }}
    style="background: var(--accent, #e8b84b);
           box-shadow: 0 4px 20px rgba(232,184,75,0.35);"
    onmouseover="this.style.boxShadow='0 8px 30px rgba(232,184,75,0.5)'"
    onmouseout="this.style.boxShadow='0 4px 20px rgba(232,184,75,0.35)'"
>
    {{-- Loading spinner --}}
    @if($loading)
        <span x-show="{{ $loading }}" x-cloak class="flex items-center gap-2">
            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10"
                        stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            {{ $loadText }}
        </span>
        <span x-show="!{{ $loading }}" class="flex items-center gap-2">
            {{ $slot }}
        </span>
    @else
        {{ $slot }}
    @endif
</button>