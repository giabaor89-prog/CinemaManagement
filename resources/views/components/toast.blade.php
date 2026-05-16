@props([
    'message' => '',
    'type'    => 'success',   // success | warning | error | info
    'duration'=> 3000,        // ms
])

@php
$styles = match($type) {
    'warning' => ['border' => 'rgba(251,191,36,.35)',  'bg' => 'rgba(251,191,36,.12)',  'text' => '#fbbf24', 'icon' => 'M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z'],
    'error'   => ['border' => 'rgba(248,113,113,.35)', 'bg' => 'rgba(248,113,113,.12)', 'text' => '#f87171', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
    'info'    => ['border' => 'rgba(96,165,250,.35)',  'bg' => 'rgba(96,165,250,.12)',  'text' => '#60a5fa', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    default   => ['border' => 'rgba(52,211,153,.35)',  'bg' => 'rgba(52,211,153,.12)',  'text' => '#34d399', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
};
@endphp

<div x-data="{
        show: false,
        message: @js($message),
        init() {
            if (this.message) {
                this.$nextTick(() => {
                    this.show = true;
                    setTimeout(() => this.show = false, {{ $duration }});
                });
            }
        }
     }"
     x-show="show"
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4 scale-95"
     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
     x-transition:leave-end="opacity-0 translate-y-4 scale-95"
     class="fixed bottom-24 right-5 z-[600] flex items-start gap-3
            px-4 py-3.5 rounded-2xl max-w-sm w-full"
     style="background: {{ $styles['bg'] }};
            border: 1px solid {{ $styles['border'] }};
            backdrop-filter: blur(24px);
            box-shadow: 0 8px 32px rgba(0,0,0,.5)">

    <svg class="w-5 h-5 flex-shrink-0 mt-0.5"
         style="color: {{ $styles['text'] }}"
         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="{{ $styles['icon'] }}"/>
    </svg>
    <p class="text-sm font-medium leading-relaxed"
       style="color: {{ $styles['text'] }}"
       x-text="message">
    </p>
</div>