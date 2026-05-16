@props(['seatMap', 'pricing'])

{{--
    Component: seat-layout
    Nhận:  $seatMap  — mảng 2D từ Controller
           $pricing  — base_price + multipliers
    Yêu cầu Alpine scope cha: toggleSeat(), isSeatSelected()
--}}
<div class="flex flex-col items-center gap-6">

    {{-- Lối vào & Lối ra indicators (nằm giữa màn hình và hàng ghế A) --}}
    <div class="flex items-center justify-between w-full px-8">
        {{-- Lối vào (trái) --}}
        <div class="flex flex-col items-center gap-1.5">
            <div class="h-1 w-16 rounded-full"
                 style="background: linear-gradient(90deg, rgba(34,197,94,.6), rgba(34,197,94,.3), transparent);
                         box-shadow: 0 0 12px rgba(34,197,94,.3);">
            </div>
            <p class="text-xs text-green-500/70 font-semibold tracking-wide uppercase">
                Lối vào
            </p>
        </div>

        {{-- Lối ra (phải) --}}
        <div class="flex flex-col items-center gap-1.5">
            <div class="h-1 w-16 rounded-full"
                 style="background: linear-gradient(90deg, transparent, rgba(34,197,94,.3), rgba(34,197,94,.6));
                         box-shadow: 0 0 12px rgba(34,197,94,.3);">
            </div>
            <p class="text-xs text-green-500/70 font-semibold tracking-wide uppercase">
                Lối ra
            </p>
        </div>
    </div>

    {{-- Grid ghế (center) --}}
    <div class="inline-block">

        @foreach($seatMap as $rowKey => $cols)
            <div class="flex items-center gap-2 mb-2.5">

                {{-- Label hàng trái --}}
                <div class="w-6 flex-shrink-0 text-center text-xs font-black text-white/25">
                    {{ $rowKey }}
                </div>

                {{-- Ghế trong hàng --}}
                <div class="flex items-center gap-1.5">
                    @foreach($cols as $colIdx => $seat)

                        @if($seat['type'] === 'aisle')
                            {{-- Lối đi --}}
                            <div class="w-4 flex-shrink-0" aria-hidden="true"></div>

                        @elseif($seat['type'] === 'double')
                            {{-- Ghế đôi Sweetbox --}}
                            @php
                                $mult  = $pricing['multipliers'][$seat['rank']]['multiplier'];
                                $price = number_format($pricing['base_price'] * $mult, 0, ',', '.');
                                $label = $rowKey . ($colIdx + 1);
                                $isInitiallyOccupied = in_array($seat['status'], ['holding', 'sold', 'broken']);
                            @endphp

                            <button
                                :disabled="isSeatOccupied('{{ $rowKey }}', {{ $colIdx }}) || {{ $isInitiallyOccupied ? 'true' : 'false' }}"
                                @click="!isSeatOccupied('{{ $rowKey }}', {{ $colIdx }}) && !{{ $isInitiallyOccupied ? 'true' : 'false' }} && toggleSeat('{{ $rowKey }}', {{ $colIdx }}, {{ $seat['rank'] }}, {{ $mult }}, 'double')"
                                :class="isSeatOccupied('{{ $rowKey }}', {{ $colIdx }}) || {{ $isInitiallyOccupied ? 'true' : 'false' }}
                                    ? 'seat-occupied'
                                    : isSeatSelected('{{ $rowKey }}', {{ $colIdx }})
                                    ? 'seat-selected'
                                    : 'seat-sweetbox'"
                                class="seat-sweetbox relative flex items-center justify-center
                                       w-[72px] h-9 transition-all duration-150
                                       cursor-pointer group rounded-lg"
                                :title="`{{ $label }} · {{ $price }}đ`"
                                aria-label="Ghế {{ $label }}"
                            >
                                {{-- Icon ghế đôi --}}
                                <svg class="w-5 h-5 opacity-50 pointer-events-none"
                                     fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>

                                {{-- Tooltip giá --}}
                                <span class="absolute -top-7 left-1/2 -translate-x-1/2
                                             px-2 py-0.5 rounded-lg bg-black/80 backdrop-blur
                                             text-[10px] text-white whitespace-nowrap
                                             opacity-0 group-hover:opacity-100
                                             transition-opacity pointer-events-none
                                             border border-white/10 z-20">
                                    {{ $label }} · {{ $price }}đ
                                </span>
                            </button>

                        @else
                            {{-- Ghế đơn --}}
                            @php
                                $seatClass = match($seat['rank']) {
                                    2 => 'seat-vip',
                                    3 => 'seat-premium',
                                    default => 'seat-std',
                                };
                                $mult  = $pricing['multipliers'][$seat['rank']]['multiplier'];
                                $price = number_format($pricing['base_price'] * $mult, 0, ',', '.');
                                $label = $rowKey . ($colIdx + 1);
                                $isInitiallyOccupied = in_array($seat['status'], ['holding', 'sold', 'broken']);
                            @endphp

                            <button
                                :disabled="isSeatOccupied('{{ $rowKey }}', {{ $colIdx }}) || {{ $isInitiallyOccupied ? 'true' : 'false' }}"
                                @click="!isSeatOccupied('{{ $rowKey }}', {{ $colIdx }}) && !{{ $isInitiallyOccupied ? 'true' : 'false' }} && toggleSeat('{{ $rowKey }}', {{ $colIdx }}, {{ $seat['rank'] }}, {{ $mult }}, 'single')"
                                :class="isSeatOccupied('{{ $rowKey }}', {{ $colIdx }}) || {{ $isInitiallyOccupied ? 'true' : 'false' }}
                                    ? 'seat-occupied'
                                    : isSeatSelected('{{ $rowKey }}', {{ $colIdx }})
                                    ? 'seat-selected'
                                    : '{{ $seatClass }}'"
                                class="{{ $seatClass }} relative w-8 h-8 rounded-xl text-[10px] font-bold
                                       transition-all duration-150 flex items-center
                                       justify-center cursor-pointer group"
                                :title="`{{ $label }} · {{ $price }}đ`"
                                aria-label="Ghế {{ $label }}"
                            >
                                {{-- Icon ghế --}}
                                <svg class="w-4 h-4 opacity-55 pointer-events-none"
                                     viewBox="0 0 20 20" fill="currentColor">
                                    <rect x="3" y="7" width="14" height="8" rx="3"/>
                                    <rect x="1" y="13" width="3" height="5" rx="1"/>
                                    <rect x="16" y="13" width="3" height="5" rx="1"/>
                                    <rect x="5" y="3" width="10" height="5" rx="2"/>
                                </svg>

                                {{-- Tooltip giá --}}
                                <span class="absolute -top-7 left-1/2 -translate-x-1/2
                                             px-2 py-0.5 rounded-lg bg-black/80 backdrop-blur
                                             text-[10px] text-white whitespace-nowrap
                                             opacity-0 group-hover:opacity-100
                                             transition-opacity pointer-events-none
                                             border border-white/10 z-20">
                                    {{ $label }} · {{ $price }}đ
                                </span>
                            </button>
                        @endif

                    @endforeach
                </div>

                {{-- Label hàng phải --}}
                <div class="w-6 flex-shrink-0 text-center text-xs font-black text-white/25">
                    {{ $rowKey }}
                </div>

            </div>
        @endforeach

    </div>

</div>