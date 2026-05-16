{{-- Stepper indicator — dùng trong booking.blade.php --}}
<div class="flex items-center gap-0 mt-8">
    @foreach([1 => 'Chọn lịch', 2 => 'Chọn ghế', 3 => 'Xác nhận'] as $n => $label)
        <div class="flex items-center {{ $n < 3 ? 'flex-1' : '' }}">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full flex items-center justify-center
                            text-xs font-bold flex-shrink-0 transition-all duration-300"
                     :class="step >= {{ $n }}
                         ? 'bg-[--accent] text-[#080810] shadow-[0_0_14px_rgba(232,184,75,.4)]'
                         : 'bg-white/6 border border-white/12 text-white/35'">
                    <span x-show="step > {{ $n }}">✓</span>
                    <span x-show="step <= {{ $n }}">{{ $n }}</span>
                </div>
                <span class="text-sm font-medium hidden sm:block transition-colors duration-300"
                      :class="step >= {{ $n }} ? 'text-white/85' : 'text-white/30'">
                    {{ $label }}
                </span>
            </div>
            @if($n < 3)
                <div class="flex-1 h-px mx-4 transition-all duration-500"
                     :class="step > {{ $n }} ? 'bg-[--accent]/50' : 'bg-white/10'">
                </div>
            @endif
        </div>
    @endforeach
</div>

