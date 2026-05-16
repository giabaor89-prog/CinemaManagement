@extends('layouts.app')

@section('title', $movie['title'] . ' — Lycoria')

@push('styles')
<style>
    [x-cloak] { display: none !important; }

    .show-backdrop {
        position: fixed; inset: 0; z-index: -1;
        background-image: url('{{ $movie['backdrop'] }}');
        background-size: cover;
        background-position: center top;
        filter: blur(28px) brightness(.3) saturate(1.4);
        transform: scale(1.08);
    }
    .show-backdrop::after {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at top,
            rgba(8,8,16,.2) 0%, rgba(8,8,16,.9) 100%);
    }
</style>
@endpush

@section('content')

{{-- Nền mờ cố định toàn trang --}}
<div class="show-backdrop" aria-hidden="true"></div>

{{-- Alpine scope: quản lý trailer modal + tabs --}}
<div class="min-h-screen pt-8 pb-24 px-4 sm:px-8 lg:px-16"
     x-data="{
         trailerOpen: false,
         activeTab: 'cast',
         trailerSrc: '',
         openTrailer() {
             this.trailerSrc = 'https://www.youtube.com/embed/{{ $movie['trailer_id'] }}?autoplay=1&rel=0';
             this.trailerOpen = true;
             document.body.style.overflow = 'hidden';
         },
         closeTrailer() {
             this.trailerOpen = false;
             this.trailerSrc  = '';
             document.body.style.overflow = '';
         }
     }">

    {{-- Module 1: Hero (poster + info + actions) --}}
    @include('partials.movie-hero', ['movie' => $movie])

    {{-- Module 2: Tabs (cast / images / info) --}}
    <div class="max-w-6xl mx-auto mt-5">
        <div class="mica-card rounded-3xl border border-white/8 p-7 lg:p-10">

            {{-- Tab nav --}}
            <div class="flex gap-1 p-1 bg-white/5 rounded-2xl w-fit mb-8">
                @foreach([['cast','Diễn viên'],['images','Hình ảnh'],['info','Thông tin']] as [$key, $label])
                    <button @click="activeTab = '{{ $key }}'"
                            :class="activeTab === '{{ $key }}'
                                ? 'bg-[--accent] text-[#080810] shadow-[0_2px_12px_rgba(232,184,75,.3)]'
                                : 'text-white/50 hover:text-white/80'"
                            class="px-5 py-2 rounded-xl text-sm font-semibold transition-all duration-200">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- Tab: Diễn viên --}}
            <div x-show="activeTab === 'cast'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-5">
                    @if($movie['cast'])
                        @foreach($movie['cast'] as $actor)
                            <x-cast-item :actor="$actor" />
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Tab: Hình ảnh --}}
            <div x-show="activeTab === 'images'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @if($movie['images'])
                        @foreach($movie['images'] as $img)
                            <div class="aspect-video rounded-2xl overflow-hidden border border-white/8 group cursor-pointer">
                                <img src="{{ $img }}" alt=""
                                     class="w-full h-full object-cover transition-transform
                                            duration-500 group-hover:scale-105"
                                     loading="lazy">
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Tab: Thông tin --}}
            <div x-show="activeTab === 'info'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="grid sm:grid-cols-2 gap-3 max-w-2xl">
                    @foreach([
                        ['Tiêu đề gốc',  $movie['original']],
                        ['Năm sản xuất', $movie['year']],
                        ['Khởi chiếu',   $movie['release_date']],
                        ['Thời lượng',   $movie['duration'] . ' phút'],
                        ['Ngôn ngữ',     $movie['language']],
                        ['Quốc gia',     $movie['country']],
                        ['Đạo diễn',     $movie['director']],
                        ['Giới hạn tuổi',$movie['rating']],
                    ] as [$label, $value])
                        <div class="flex items-start gap-4 p-4 bg-white/3 rounded-2xl border border-white/6">
                            <span class="text-xs text-white/35 font-medium w-28 flex-shrink-0 pt-0.5">
                                {{ $label }}
                            </span>
                            <span class="text-sm font-semibold text-white/85">{{ $value }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    {{-- Module 3: Trailer Modal --}}
    @include('partials.trailer-modal')

</div>

@endsection