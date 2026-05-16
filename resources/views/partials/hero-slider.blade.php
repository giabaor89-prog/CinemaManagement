{{-- $slides là Collection từ MovieRepository::getNowShowing() --}}

@push('styles')
<style>
    #trailerModal {
        animation: fadeIn 0.2s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    #trailerFrame {
        background: #000;
    }
</style>
@endpush

<script>
    window.HERO_SLIDES = {!! $slides->map(fn($s) => [
        'title'       => $s->title,
        'year'        => $s->release_date?->format('Y') ?? '',
        'release'     => $s->status === 'now_showing' ? 'Đang chiếu' : 'Sắp chiếu',
        'duration'    => $s->duration . ' phút',
        'score'       => $s->score,
        'genres'      => $s->genres->pluck('name')->toArray(),
        'desc'        => $s->description,
        'img'         => $s->backdrop_url ?? $s->poster_url,
        'thumb'       => $s->poster_url,
        'slug'        => $s->slug,
        'trailer_url' => $s->trailer_url ?? '#',
    ])->toJson() !!};
</script>

<section class="hero" id="heroSection">
    @php $first = $slides->first() @endphp

    <div class="hero-bg" id="heroBg"
         style="background-image: url('{{ $first?->backdrop_url ?? $first?->poster_url }}')">
    </div>
    <div class="hero-ov"></div>
    <div class="hero-progress" id="heroProgress"></div>

    <div class="hero-body">
        <div class="hero-meta" id="heroMeta">
            <span class="hb hb-score">★ {{ $first?->score }}</span>
            <span class="hb">{{ $first?->release_date?->format('Y') }}</span>
            <span class="hb hb-release">
                {{ $first?->status === 'now_showing' ? 'Đang chiếu' : 'Sắp chiếu' }}
            </span>
            <span class="hb">{{ $first?->duration }} phút</span>
            @foreach($first?->genres ?? [] as $genre)
                <span class="hb">{{ $genre->name }}</span>
            @endforeach
        </div>

        <h1 class="hero-title" id="heroTitle">{{ $first?->title }}</h1>
        <p  class="hero-desc"  id="heroDesc">{{ $first?->description }}</p>

        <div class="hero-actions">
            <a href="{{ route('movies.booking', $first?->slug) }}"
               id="heroTicketBtn" class="btn-ticket">
                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20 12v-2h-2V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3h2v-2zM14 17H4V7h10z"/>
                </svg>
                Đặt vé ngay
            </a>
            <button id="heroTrailerBtn" class="btn-trailer">
                <svg width="14" height="14" fill="none" stroke="currentColor"
                     stroke-width="2.2" viewBox="0 0 24 24">
                    <polygon points="5 3 19 12 5 21 5 3"/>
                </svg>
                Xem Trailer
            </button>
        </div>
    </div>

    <div class="hero-strip-wrap">
        <div class="hero-strip" id="heroStrip">
            @foreach($slides as $i => $slide)
                <button class="hthumb {{ $i === 0 ? 'active' : '' }}"
                        data-index="{{ $i }}"
                        aria-label="{{ $slide->title }}">
                    <img src="{{ $slide->poster_url }}" alt="{{ $slide->title }}">
                    <div class="hthumb-label">{{ $slide->title }}</div>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Trailer Modal --}}
    <div id="trailerModal" class="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4"
         style="display: none;">
        <div class="relative w-full max-w-4xl">
            <button id="closeTrailerBtn" class="absolute -top-12 right-0 text-white text-2xl hover:text-white/70">
                ✕
            </button>
            <div class="relative w-full" style="padding-bottom: 56.25%;">
                <iframe id="trailerFrame" 
                        class="absolute inset-0 w-full h-full rounded-xl"
                        src="" 
                        frameborder="0" 
                        allow="autoplay; encrypted-media"
                        allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function () {
    const SLIDES   = window.HERO_SLIDES;
    const BASE_URL = '{{ url('/phim') }}';
    const INTERVAL = 5000;

    let current = 0;
    let timer   = null;

    const heroBg       = document.getElementById('heroBg');
    const heroMeta     = document.getElementById('heroMeta');
    const heroTitle    = document.getElementById('heroTitle');
    const heroDesc     = document.getElementById('heroDesc');
    const heroTicket   = document.getElementById('heroTicketBtn');
    const heroTrailer  = document.getElementById('heroTrailerBtn');
    const heroProgress = document.getElementById('heroProgress');
    const thumbs       = document.querySelectorAll('.hthumb');
    const trailerModal = document.getElementById('trailerModal');
    const trailerFrame = document.getElementById('trailerFrame');
    const closeTrailerBtn = document.getElementById('closeTrailerBtn');

    function openTrailerModal(trailerId) {
        if (!trailerId) return;
        const embedUrl = `https://www.youtube.com/embed/${trailerId}?autoplay=1&rel=0`;
        trailerFrame.src = embedUrl;
        trailerModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeTrailerModal() {
        trailerModal.style.display = 'none';
        trailerFrame.src = '';
        document.body.style.overflow = '';
    }

    function buildMeta(s) {
        const genreTags = (s.genres || []).map(g => `<span class="hb">${g}</span>`).join('');
        return `
            <span class="hb hb-score">★ ${s.score}</span>
            <span class="hb">${s.year}</span>
            <span class="hb hb-release">${s.release}</span>
            <span class="hb">${s.duration}</span>
            ${genreTags}
        `;
    }

    function extractYoutubeId(url) {
        if (!url) return null;
        try {
            const u = new URL(url);
            return u.searchParams.get('v') || u.pathname.replace('/', '');
        } catch { return null; }
    }

    function switchHero(idx, fromUser = false) {
        if (idx === current) return;
        current = idx;
        const s = SLIDES[idx];

        heroBg.style.opacity = '0';
        setTimeout(() => {
            heroBg.style.backgroundImage = `url('${s.img}')`;
            heroBg.style.opacity = '1';
        }, 280);

        heroTitle.style.opacity = '0';
        heroDesc.style.opacity  = '0';
        setTimeout(() => {
            heroMeta.innerHTML    = buildMeta(s);
            heroTitle.textContent = s.title;
            heroDesc.textContent  = s.desc;
            heroTicket.href       = `${BASE_URL}/${s.slug}/dat-ve`;

            // Cập nhật trailer button
            const trailerId = extractYoutubeId(s.trailer_url);
            heroTrailer.dataset.trailerId = trailerId || '';

            heroTitle.style.opacity = '1';
            heroDesc.style.opacity  = '1';
        }, 200);

        thumbs.forEach((t, i) => t.classList.toggle('active', i === idx));
        if (fromUser) resetTimer();
    }

    function nextSlide() {
        switchHero((current + 1) % SLIDES.length);
    }

    function resetTimer() {
        clearInterval(timer);
        heroProgress.style.transition = 'none';
        heroProgress.style.width = '0%';
        setTimeout(() => {
            heroProgress.style.transition = `width ${INTERVAL}ms linear`;
            heroProgress.style.width = '100%';
        }, 50);
        timer = setInterval(nextSlide, INTERVAL);
    }

    thumbs.forEach((thumb, i) => {
        thumb.addEventListener('click', () => switchHero(i, true));
    });

    // Trailer button — mở modal trailer
    heroTrailer.addEventListener('click', function () {
        const trailerId = this.dataset.trailerId;
        openTrailerModal(trailerId);
    });

    // Close modal button
    closeTrailerBtn.addEventListener('click', closeTrailerModal);

    // Close modal by clicking outside (on darkened background)
    trailerModal.addEventListener('click', function (e) {
        if (e.target === this) {
            closeTrailerModal();
        }
    });

    // Close modal on ESC key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && trailerModal.style.display === 'flex') {
            closeTrailerModal();
        }
    });

    heroTitle.style.transition = 'opacity .25s ease';
    heroDesc.style.transition  = 'opacity .25s ease';

    // Set trailer ID cho slide đầu tiên
    if (SLIDES.length > 0) {
        const firstTrailerId = extractYoutubeId(SLIDES[0].trailer_url);
        heroTrailer.dataset.trailerId = firstTrailerId || '';
    }

    resetTimer();
})();
</script>
@endpush