{{--
    $branches  = Collection of CinemaBranch models
    $showtimes = Collection grouped by branch_id → date → [Showtime]
--}}

<div class="max-w-5xl mx-auto"
     x-show="step === 1"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-x-4"
     x-transition:enter-end="opacity-100 translate-x-0"
     style="display: block;">

    <div class="mica-card rounded-3xl border border-white/8 p-7 lg:p-10">

        {{-- ── Bước 1.1: Chọn Rạp ── --}}
        <div class="mb-10">
            <h2 class="text-lg lg:text-xl font-bold mb-5 text-white/90">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
                           text-xs font-bold text-[#080810]" style="background: var(--accent)">
                    1
                </span>
                <span class="ml-3">Chọn Rạp Chiếu</span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($branches as $branch)
                    {{-- Chỉ hiện rạp có ít nhất 1 suất chiếu cho phim này --}}
                    @if($showtimes->has($branch->id))
                        <button
                            @click="selectBranch({{ $branch->id }}, '{{ addslashes($branch->name) }}')"
                            :class="selectedBranch === {{ $branch->id }}
                                ? 'border-[rgba(232,184,75,.6)] bg-[rgba(232,184,75,.1)]'
                                : 'border-white/10 bg-white/4 hover:border-white/20'"
                            class="text-left p-4 rounded-2xl border transition-all duration-200">

                            <div class="font-semibold text-sm mb-1"
                                 :class="selectedBranch === {{ $branch->id }}
                                    ? 'text-[--accent]' : 'text-white/85'">
                                {{ $branch->name }}
                            </div>
                            <div class="text-xs"
                                 :class="selectedBranch === {{ $branch->id }}
                                    ? 'text-white/60' : 'text-white/40'">
                                {{ $branch->address }}
                            </div>
                        </button>
                    @endif
                @endforeach
            </div>
        </div>

        <hr class="border-white/10 my-8">

        {{-- ── Bước 1.2: Chọn Ngày (lọc theo rạp đã chọn) ── --}}
        <div class="mb-10">
            <h2 class="text-lg lg:text-xl font-bold mb-5 text-white/90">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
                           text-xs font-bold text-[#080810]" style="background: var(--accent)">
                    2
                </span>
                <span class="ml-3">Chọn Ngày</span>
            </h2>

            {{-- Chưa chọn rạp --}}
            <div x-show="selectedBranch === null"
                 class="flex items-center justify-center p-6 rounded-2xl
                        bg-white/4 border border-white/10">
                <p class="text-sm text-white/35">Vui lòng chọn rạp trước</p>
            </div>

            {{-- Mỗi rạp có danh sách ngày riêng --}}
            @foreach($showtimes as $branchId => $dateGroups)
                <div x-show="selectedBranch === {{ $branchId }}"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0">

                    <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide">
                        @foreach($dateGroups as $dateKey => $dayShowtimes)
                            @php
                                $ts      = strtotime($dateKey);
                                $dayName = ['CN','T2','T3','T4','T5','T6','T7'][date('w', $ts)];
                                $dayNum  = date('d', $ts);
                                $month   = 'Th.' . date('n', $ts);
                            @endphp

                            <button
                                @click="selectDate('{{ $dateKey }}')"
                                :class="selectedDate === '{{ $dateKey }}'
                                    ? 'border-[rgba(232,184,75,.6)] bg-[rgba(232,184,75,.1)]'
                                    : 'border-white/10 bg-white/4 hover:border-white/20'"
                                class="flex flex-col items-center justify-center px-4 py-4
                                       rounded-2xl border transition-all duration-200 min-w-max">

                                <div class="text-xs font-bold mb-1"
                                     :class="selectedDate === '{{ $dateKey }}'
                                        ? 'text-[--accent]' : 'text-white/50'">
                                    {{ $dayName }}
                                </div>
                                <div class="text-lg font-black"
                                     :class="selectedDate === '{{ $dateKey }}'
                                        ? 'text-[--accent]' : 'text-white/85'">
                                    {{ $dayNum }}
                                </div>
                                <div class="text-xs"
                                     :class="selectedDate === '{{ $dateKey }}'
                                        ? 'text-white/60' : 'text-white/40'">
                                    {{ $month }}
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ── Bước 1.3: Chọn Suất Chiếu (lọc theo rạp + ngày) ── --}}
        <div class="mb-10">
            <h2 class="text-lg lg:text-xl font-bold mb-5 text-white/90">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg
                           text-xs font-bold text-[#080810]" style="background: var(--accent)">
                    3
                </span>
                <span class="ml-3">Chọn Suất Chiếu</span>
            </h2>

            {{-- Chưa chọn rạp --}}
            <div x-show="selectedBranch === null"
                 class="flex items-center justify-center p-8 rounded-2xl
                        bg-white/4 border border-white/10">
                <p class="text-sm text-white/35">Vui lòng chọn rạp và ngày trước</p>
            </div>

            {{-- Loop: rạp → ngày → suất chiếu --}}
            @foreach($showtimes as $branchId => $dateGroups)
                @foreach($dateGroups as $dateKey => $dayShowtimes)
                    <div x-show="selectedBranch === {{ $branchId }}
                              && selectedDate === '{{ $dateKey }}'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">

                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                            @foreach($dayShowtimes as $ti => $show)
                                @php
                                    // Số ghế thực: đếm từ room.seats (chỉ available), trừ ticket_seats đã sold/holding
                                    $totalSeats  = $show->room->seats()
                                                       ->whereIn('status', ['available'])
                                                       ->count();
                                    $soldSeats   = $show->ticketSeats
                                                       ->whereIn('status', ['sold', 'holding'])
                                                       ->count();
                                    $availSeats  = max(0, $totalSeats - $soldSeats);
                                @endphp

                                <button
                                    @click="selectShowtime(
                                        {{ $show->id }},
                                        '{{ $show->start_time->format('H:i') }}',
                                        '{{ $show->room->room_type }}',
                                        '{{ $show->room->name }}')"
                                    :class="selectedShowtimeIdx === {{ $show->id }}
                                        ? 'border-[rgba(232,184,75,.6)] bg-[rgba(232,184,75,.1)]'
                                        : 'border-white/10 bg-white/4 hover:border-white/20'"
                                    class="flex flex-col items-center justify-center p-4
                                           rounded-2xl border transition-all duration-200">

                                    <div class="text-base font-black mb-1"
                                         :class="selectedShowtimeIdx === {{ $show->id }}
                                            ? 'text-[--accent]' : 'text-white/85'">
                                        {{ $show->start_time->format('H:i') }}
                                    </div>
                                    <div class="text-xs mb-2"
                                         :class="selectedShowtimeIdx === {{ $show->id }}
                                            ? 'text-white/60' : 'text-white/40'">
                                        {{ $show->room->room_type }}
                                    </div>
                                    <div class="text-xs font-semibold"
                                         :class="{{ $availSeats }} > 0
                                            ? (selectedShowtimeIdx === {{ $show->id }}
                                                ? 'text-[--accent]' : 'text-emerald-400')
                                            : 'text-red-400'">
                                        {{ $availSeats }} chỗ
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endforeach

            {{-- Chưa chọn ngày (đã chọn rạp) --}}
            <div x-show="selectedBranch !== null && selectedDate === ''"
                 x-transition:enter="transition ease-out duration-200"
                 class="flex items-center justify-center p-8 rounded-2xl
                        bg-white/4 border border-white/10">
                <p class="text-sm text-white/35">Vui lòng chọn ngày để xem suất chiếu</p>
            </div>
        </div>

        {{-- Navigation --}}
        <div class="flex justify-end gap-3 pt-6 border-t border-white/10">
            <button
                :disabled="!canProceedStep1"
                @click="goToStep2()"
                :class="canProceedStep1
                    ? 'text-[#080810] cursor-pointer hover:opacity-90'
                    : 'bg-white/5 text-white/25 cursor-not-allowed border border-white/8'"
                :style="canProceedStep1
                    ? 'background:var(--accent);box-shadow:0 4px 20px var(--accent-glow)'
                    : ''"
                class="flex items-center gap-2 px-7 py-3 rounded-2xl
                       font-bold text-sm transition-all duration-200">
                Tiếp: Chọn Ghế
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

    </div>
</div>