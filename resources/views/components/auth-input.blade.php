@props([
    'label'       => '',
    'type'        => 'text',
    'name'        => '',
    'placeholder' => '',
    'model'       => '',          // tên biến Alpine x-model
    'errorModel'  => '',          // tên biến lỗi Alpine (errors.fieldName)
    'errorMsg'    => '',          // nội dung thông báo lỗi
    'autocomplete'=> 'off',
    'showToggle'  => false,       // hiện nút toggle show/hide password
])

@php
    $serverError = $name ? $errors->first($name) : '';
    $inputId     = 'input_' . $name . '_' . uniqid();
@endphp

<div class="flex flex-col gap-1.5"
     @if($model) x-data="{ showPw: false }" @endif>

    {{-- Label --}}
    @if($label)
        <label for="{{ $inputId }}"
               class="text-xs font-semibold text-white/55 tracking-wide uppercase">
            {{ $label }}
        </label>
    @endif

    {{-- Input wrapper --}}
    <div class="relative">
        <input
            id="{{ $inputId }}"
            @if($showToggle && $model)
                :type="showPw ? 'text' : 'password'"
            @else
                type="{{ $type }}"
            @endif
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            autocomplete="{{ $autocomplete }}"
            value="{{ $type !== 'password' ? old($name) : '' }}"
            @if($model) x-model="{{ $model }}" @endif
            @if($errorModel)
                @blur="{{ $errorModel }} = !{{ $model }}.trim()"
                :class="{{ $errorModel }}
                    ? 'border-red-500/60 bg-red-500/5 focus:border-red-500/80 focus:ring-red-500/20'
                    : 'border-white/10 bg-white/5 focus:border-[rgba(232,184,75,.6)] focus:ring-[rgba(232,184,75,.15)]'"
            @else
                class="border-white/10 bg-white/5 focus:border-[rgba(232,184,75,.6)]
                       focus:ring-[rgba(232,184,75,.15)]"
            @endif
            class="w-full px-4 py-3.5 rounded-2xl border text-sm text-white
                   placeholder-white/25 outline-none transition-all duration-200
                   focus:ring-2
                   @if(!$errorModel) border-white/10 bg-white/5
                       focus:border-[rgba(232,184,75,.6)] focus:ring-[rgba(232,184,75,.15)]
                   @endif
                   {{ $showToggle ? 'pr-12' : '' }}"
            {{ $attributes->except(['class']) }}
        >

        {{-- Toggle show/hide password --}}
        @if($showToggle && $model)
            <button type="button"
                    @click="showPw = !showPw"
                    class="absolute right-3.5 top-1/2 -translate-y-1/2
                           text-white/30 hover:text-white/70
                           transition-colors duration-200 p-1">
                {{-- Eye open --}}
                <svg x-show="!showPw" class="w-4 h-4" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                {{-- Eye closed --}}
                <svg x-show="showPw" class="w-4 h-4" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94
                             M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19
                             m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                    <line x1="1" y1="1" x2="23" y2="23"/>
                </svg>
            </button>
        @endif
    </div>

    {{-- Lỗi từ AlpineJS (client-side) --}}
    @if($errorModel && $errorMsg)
        <p x-show="{{ $errorModel }}"
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="opacity-0 -translate-y-1"
           x-transition:enter-end="opacity-100 translate-y-0"
           class="flex items-center gap-1.5 text-xs text-red-400 font-medium mt-0.5"
           x-cloak>
            <svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                      clip-rule="evenodd"/>
            </svg>
            {{ $errorMsg }}
        </p>
    @endif

    {{-- Lỗi từ Server (Laravel Validator) --}}
    @if($serverError)
        <p class="flex items-center gap-1.5 text-xs text-red-400 font-medium mt-0.5">
            <svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                      clip-rule="evenodd"/>
            </svg>
            {{ $serverError }}
        </p>
    @endif

</div>