<?php
// [DEPRECATED] Replaced by AI-only pipeline

namespace App\Services\Chat;

use App\Models\Movie;
use App\Models\Showtime;
use App\Models\CinemaBranch;
use App\Models\Voucher;
use Carbon\Carbon;

/**
 * RuleBasedLayer — xử lý các intent rõ ràng, trả thẳng không qua AI.
 *
 * Nguyên tắc phân loại:
 *   TRẢ THẲNG (handle ở đây):
 *     - greeting          : chào hỏi thuần túy
 *     - movie_list        : "phim đang chiếu", "phim sắp chiếu"
 *     - movie_search      : "phim [tên]", "tìm phim X"
 *     - showtime_query    : "lịch chiếu", "chiếu lúc mấy giờ"
 *     - price_query       : "giá vé", "vé bao nhiêu"
 *     - voucher_query     : "mã giảm giá", "voucher"
 *     - branch_query      : "rạp ở đâu", "địa chỉ"
 *     - membership_query  : "thành viên", "tích điểm"
 *     - farewell          : "tạm biệt", "cảm ơn"
 *
 *   CHUYỂN FORM (không qua AI):
 *     - booking_intent    : "đặt vé", "mua vé"      → ACTION:BOOKING
 *     - contact_intent    : "liên hệ", "khiếu nại"  → ACTION:CONTACT
 *
 *   CHUYỂN AI (return null):
 *     - câu hỏi mở, tư vấn, không match rule nào
 */
class RuleBasedLayer
{
    // ── Intent keyword patterns ───────────────────────────────────────────

    private array $intentPatterns = [

        // Chuyển form ngay — KHÔNG qua AI
        'booking_intent' => [
            'đặt vé', 'mua vé', 'book vé', 'đặt chỗ', 'mua chỗ',
            'đặt ghế', 'mua ghế', 'chọn ghế',
        ],
        'contact_intent' => [
            'liên hệ', 'phản ánh', 'khiếu nại', 'góp ý', 'báo lỗi',
            'hỗ trợ tài khoản', 'tài khoản bị', 'quên mật khẩu',
            'không đăng nhập được', 'lỗi thanh toán', 'hoàn tiền',
            'hủy vé', 'refund',
        ],

        // Trả thẳng từ DB
        'greeting' => [
            'xin chào', 'hello', 'hi', 'chào', 'hey', 'alo', 'chào bạn',
        ],
        'farewell' => [
            'tạm biệt', 'bye', 'goodbye', 'cảm ơn', 'thank', 'thanks',
            'cám ơn',
        ],
        'movie_list' => [
            'phim đang chiếu', 'đang chiếu', 'phim sắp chiếu', 'sắp chiếu',
            'phim mới', 'có phim gì', 'phim nào đang',
        ],
        'showtime_query' => [
            'suất chiếu', 'lịch chiếu', 'giờ chiếu', 'mấy giờ chiếu',
            'chiếu lúc', 'chiếu khi nào', 'xem lúc mấy giờ',
        ],
        'price_query' => [
            'giá vé', 'vé bao nhiêu', 'bao nhiêu tiền', 'giá bao nhiêu',
            'chi phí', 'phí vào cửa', 'giá ghế',
        ],
        'voucher_query' => [
            'mã giảm giá', 'voucher', 'coupon', 'khuyến mãi', 'giảm giá',
            'ưu đãi', 'mã khuyến mãi', 'code giảm',
        ],
        'branch_query' => [
            'rạp ở đâu', 'địa chỉ', 'chi nhánh', 'ở đâu', 'vị trí rạp',
            'rạp nào', 'các rạp',
        ],
        'membership_query' => [
            'thành viên', 'điểm', 'hạng', 'bronze', 'silver', 'gold',
            'tích điểm', 'thẻ thành viên', 'rank',
        ],
    ];

    // ── Public entry point ────────────────────────────────────────────────

    /**
     * @return array|null  array = trả thẳng; null = chuyển AI
     * @param bool $isFirstMessage - Is this the first message in conversation (để biết có show greeting hay không)
     */
    public function handle(string $message, bool $isFirstMessage = true): ?array
    {
        $normalized = $this->normalize($message);
        $intent     = $this->detectIntent($normalized, $isFirstMessage);

        return match ($intent) {
            // Chuyển form
            'booking_intent' => $this->handleBookingIntent(),
            'contact_intent' => $this->handleContactIntent(),

            // Trả thẳng
            'greeting'         => $this->handleGreeting(),
            'farewell'         => $this->handleFarewell(),
            'movie_list'       => $this->handleMovieList($normalized),
            'showtime_query'   => $this->handleShowtimeQuery($normalized, $message),
            'price_query'      => $this->handlePriceQuery(),
            'voucher_query'    => $this->handleVoucherQuery(),
            'branch_query'     => $this->handleBranchQuery(),
            'membership_query' => $this->handleMembership(),

            // Chuyển AI
            default => null,
        };
    }

    // ── Intent Detection ──────────────────────────────────────────────────

    private function detectIntent(string $text, bool $isFirstMessage = true): ?string
    {
        // booking & contact được ưu tiên cao nhất
        foreach (['booking_intent', 'contact_intent'] as $priority) {
            foreach ($this->intentPatterns[$priority] as $kw) {
                if (str_contains($text, $kw)) {
                    return $priority;
                }
            }
        }

        // Greeting chỉ match khi:
        // 1. Đây là message đầu tiên trong cuộc trò chuyện (isFirstMessage = true)
        // 2. Message là greeting thuần
        // KHÔNG cho phép greeting lần thứ 2+ trong conversation để tránh spam greeting
        if ($isFirstMessage && $this->isPureGreeting($text)) {
            return 'greeting';
        }

        // Các intent còn lại theo thứ tự ưu tiên
        $order = [
            'movie_list', 'showtime_query', 'price_query',
            'voucher_query', 'branch_query', 'membership_query', 'farewell',
        ];

        foreach ($order as $intent) {
            foreach ($this->intentPatterns[$intent] as $kw) {
                if (str_contains($text, $kw)) {
                    return $intent;
                }
            }
        }

        return null; // → AI
    }

    private function isPureGreeting(string $text): bool
    {
        foreach ($this->intentPatterns['greeting'] as $kw) {
            if (!str_contains($text, $kw)) continue;

            // Ngắn → chắc chắn là greeting thuần
            if (mb_strlen($text) <= 20) return true;

            // Có từ hành động → không phải greeting thuần
            $actionWords = [
                'tư vấn', 'giúp', 'cần', 'hỏi', 'muốn', 'thích',
                'phim', 'vé', 'đặt', 'mua', 'xem', 'giá', 'lịch',
            ];
            foreach ($actionWords as $action) {
                if (str_contains($text, $action)) return false;
            }

            return true;
        }
        return false;
    }

    private function normalize(string $text): string
    {
        return mb_strtolower(trim($text));
    }

    // ── Handlers: Chuyển form ────────────────────────────────────────────

    private function handleBookingIntent(): array
    {
        // Lấy tối đa 3 phim đang chiếu nổi bật nhất
        $movies = Movie::where('status', 'now_showing')
            ->orderByDesc('score')
            ->limit(3)
            ->get();

        // Build danh sách phim với link đặt vé
        $movieListHtml = '';
        foreach ($movies as $movie) {
            $bookingUrl   = route('movies.booking', $movie->slug);
            $movieListHtml .= "
            <li>
                <span class='chat-movie-title'>🎬 {$movie->title}</span>
                <a href='{$bookingUrl}' class='chat-btn-inline' target='_blank'>Đặt vé</a>
            </li>";
        }

        // Fallback nếu không có phim nào
        if (empty($movieListHtml)) {
            $nowShowingUrl = route('movies.now-showing');
            $movieListHtml = "<li>👉 <a href='{$nowShowingUrl}' target='_blank'>Xem danh sách phim đang chiếu</a></li>";
        }

        $nowShowingUrl = route('movies.now-showing');

        $html = "
    <div class='chat-action-card booking-card'>
        <p class='chat-card-intro'>🎟️ Mình có thể giúp bạn đặt vé nhanh chóng!</p>

        <p class='chat-card-label'>Phim đang chiếu nổi bật:</p>
        <ul class='chat-movie-list'>
            {$movieListHtml}
        </ul>

        <p class='chat-card-note'>
            👉 Chọn phim, chọn ghế, thêm combo bắp nước và thanh toán trực tiếp tại trang đặt vé.
        </p>

        <div class='chat-cta'>
            <a href='{$nowShowingUrl}' class='chat-btn-primary' target='_blank'>
                🎬 Xem tất cả phim đang chiếu
            </a>
        </div>

        <small class='chat-card-small'>
            ⏳ Ghế giữ trong 15 phút sau khi chọn — thanh toán sớm để đảm bảo chỗ nhé!
        </small>
    </div>";

        return [
            'content' => $html,
            'type'    => 'html',
        ];
    }

    private function handleContactIntent(): array
    {
        $contactUrl = route('pages.contact');

        $html = "
    <div class='chat-action-card contact-card'>
        <p class='chat-card-intro'>📞 Mình luôn sẵn sàng hỗ trợ bạn!</p>

        <p class='chat-card-note'>
            Nếu bạn cần phản ánh, góp ý hoặc cần hỗ trợ thêm,
            hãy gửi yêu cầu trực tiếp đến đội ngũ Lycoria nhé.
        </p>

        <ul class='chat-contact-list'>
            <li>💬 Phản hồi về chất lượng dịch vụ</li>
            <li>🎟️ Vấn đề liên quan đến đặt vé / thanh toán</li>
            <li>🍿 Góp ý về trải nghiệm tại rạp</li>
            <li>🔐 Hỗ trợ tài khoản</li>
        </ul>

        <div class='chat-cta'>
            <a href='{$contactUrl}' class='chat-btn-primary' target='_blank'>
                📩 Gửi yêu cầu hỗ trợ
            </a>
        </div>

        <div class='chat-hotline'>
            <span>Hoặc liên hệ trực tiếp:</span>
            <a href='tel:18006789'>📞 1800 6789</a>
            <span class='chat-hotline-hours'>(8:00 – 22:00 hằng ngày)</span>
        </div>

        <small class='chat-card-small'>
            ⏱️ Đội ngũ sẽ phản hồi bạn trong thời gian sớm nhất.
        </small>
    </div>";

        return [
            'content' => $html,
            'type'    => 'html',
        ];
    }

    // ── Handlers: Trả thẳng ─────────────────────────────────────────────

    private function handleGreeting(): array
    {
        return ChatCategoryManager::getGreetingWithCategories();
    }

    private function handleFarewell(): array
    {
        return [
            'content' => "Cảm ơn bạn đã ghé thăm Lycoria! 🎬\nChúc bạn xem phim vui vẻ 🍿 Hẹn gặp lại!",
            'type'    => 'text',
        ];
    }

    /**
     * Phim đang chiếu / sắp chiếu — query DB thật
     */
    private function handleMovieList(string $text): array
    {
        // Xác định status từ keyword
        $status = str_contains($text, 'sắp') ? 'coming_soon' : 'now_showing';
        $label  = $status === 'now_showing' ? 'đang chiếu' : 'sắp chiếu';

        $movies = Movie::where('status', $status)
            ->with('genres')
            ->orderByDesc('score')
            ->limit(5)
            ->get();

        if ($movies->isEmpty()) {
            return [
                'content' => "Hiện chưa có phim $label nào tại Lycoria bạn ơi 😊\nBạn thử hỏi về phim " . ($status === 'now_showing' ? 'sắp chiếu' : 'đang chiếu') . " nhé!",
                'type'    => 'text',
            ];
        }

        return [
            'content' => "Đây là các phim $label nổi bật tại Lycoria 🎬",
            'type'    => 'movies',
            'items'   => $movies->map(fn($m) => [
                'title'       => $m->title,
                'score'       => $m->score,
                'genre'       => $m->genres->first()?->name,
                'duration'    => $m->duration . ' phút',
                'rating'      => $m->rating_age ?? 'P',
                'poster'      => $m->poster_url,
                'url'         => route('movies.show', $m->slug),
                'booking_url' => $status === 'now_showing'
                    ? route('movies.booking', $m->slug)
                    : null,
            ])->toArray(),
        ];
    }

    /**
     * Lịch chiếu — query DB thật, hỗ trợ:
     *   - "lịch chiếu hôm nay/ngày mai"
     *   - "phim [tên] chiếu lúc mấy giờ"
     */
    private function handleShowtimeQuery(string $normalized, string $original): array
    {
        // Thử extract tên phim từ message
        $movieTitle = $this->extractMovieName($normalized);

        // Case 1: hỏi lịch phim cụ thể
        if ($movieTitle) {
            return $this->handleShowtimeByMovie($movieTitle);
        }

        // Case 2: hỏi lịch hôm nay/ngày mai
        $targetDate = str_contains($normalized, 'mai') ? Carbon::tomorrow() : Carbon::today();
        $dateLabel  = $targetDate->isToday() ? 'hôm nay' : 'ngày mai';

        $showtimes = Showtime::with(['movie', 'room.branch'])
            ->whereDate('start_time', $targetDate)
            ->where('available_seats', '>', 0)
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        if ($showtimes->isEmpty()) {
            return [
                'content' => "Hiện chưa có suất chiếu nào $dateLabel còn ghế trống 😅\nBạn thử hỏi ngày khác hoặc xem danh sách phim nhé!",
                'type'    => 'text',
            ];
        }

        return [
            'content' => "Các suất chiếu $dateLabel còn ghế trống tại Lycoria 🎬",
            'type'    => 'showtimes',
            'items'   => $showtimes->map(fn($s) => [
                'movie'  => $s->movie?->title,
                'time'   => $s->start_time->format('H:i'),
                'branch' => $s->room?->branch?->name,
                'room'   => $s->room?->name,
                'seats'  => $s->available_seats . ' chỗ còn',
                'price'  => number_format($s->base_price, 0, ',', '.') . 'đ',
                'url'    => $s->movie
                    ? route('movies.booking', $s->movie->slug)
                    : '#',
            ])->toArray(),
        ];
    }

    /**
     * Lịch chiếu theo tên phim cụ thể
     */
    private function handleShowtimeByMovie(string $movieTitle): array
    {
        // Tìm phim gần đúng
        $movie = Movie::where('title', 'like', "%{$movieTitle}%")
            ->orWhere('original_title', 'like', "%{$movieTitle}%")
            ->where('status', 'now_showing')
            ->first();

        if (!$movie) {
            return [
                'content' => "Mình không tìm thấy phim \"$movieTitle\" đang chiếu tại Lycoria 😊\nBạn thử kiểm tra lại tên phim hoặc xem danh sách phim đang chiếu nhé!",
                'type'    => 'text',
            ];
        }

        $showtimes = Showtime::with(['room.branch'])
            ->where('movie_id', $movie->id)
            ->where('start_time', '>=', Carbon::now())
            ->where('available_seats', '>', 0)
            ->orderBy('start_time')
            ->limit(6)
            ->get();

        if ($showtimes->isEmpty()) {
            return [
                'content' => "Phim \"{$movie->title}\" hiện không còn suất chiếu nào trống 😅\nBạn thử xem các phim khác nhé!",
                'type'    => 'text',
            ];
        }

        return [
            'content' => "Lịch chiếu phim \"{$movie->title}\" tại Lycoria 🎬",
            'type'    => 'showtimes',
            'items'   => $showtimes->map(fn($s) => [
                'movie'  => $movie->title,
                'time'   => $s->start_time->format('H:i - d/m'),
                'branch' => $s->room?->branch?->name,
                'room'   => $s->room?->name . ' (' . $s->room?->room_type . ')',
                'seats'  => $s->available_seats . ' chỗ còn',
                'price'  => number_format($s->base_price, 0, ',', '.') . 'đ',
                'url'    => route('movies.booking', $movie->slug),
            ])->toArray(),
        ];
    }

    /**
     * Giá vé — query seat_tiers + showtime đại diện
     */
    private function handlePriceQuery(): array
    {
        // Lấy giá base từ showtime đang active gần nhất
        $showtime = Showtime::where('start_time', '>=', Carbon::now())
            ->where('available_seats', '>', 0)
            ->orderBy('start_time')
            ->first();

        $basePrice = $showtime?->base_price ?? 85000;

        // Lấy các hạng ghế
        $tiers = \App\Models\SeatTier::orderBy('price_multiplier')->get();

        if ($tiers->isEmpty()) {
            return [
                'content' => "Giá vé tại Lycoria từ " . number_format($basePrice, 0, ',', '.') . "đ 🎟️\nBạn liên hệ nhân viên để biết giá cụ thể theo từng suất chiếu nhé!",
                'type'    => 'text',
            ];
        }

        $priceLines = $tiers->map(fn($t) => [
            'label'   => $t->name,
            'subtext' => number_format((int)($basePrice * $t->price_multiplier), 0, ',', '.') . 'đ / vé',
        ]);

        return [
            'content' => "Bảng giá vé tại Lycoria 🎟️\n(Giá có thể thay đổi theo suất chiếu đặc biệt)",
            'type'    => 'links',
            'items'   => $priceLines->toArray(),
        ];
    }

    /**
     * Voucher — query DB thật, chỉ lấy voucher còn hiệu lực
     */
    private function handleVoucherQuery(): array
    {
        $now      = Carbon::now();
        $vouchers = Voucher::where(function ($q) use ($now) {
                // Chưa hết hạn hoặc không có ngày hết hạn
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', $now);
            })
            ->where(function ($q) {
                // Còn lượt dùng hoặc không giới hạn lượt
                $q->whereNull('usage_limit')
                  ->orWhereRaw('used_count < usage_limit');
            })
            ->orderBy('discount_value', 'desc')
            ->limit(5)
            ->get();

        if ($vouchers->isEmpty()) {
            return [
                'content' => "Hiện tại Lycoria chưa có mã giảm giá nào đang hoạt động 😊\nBạn theo dõi fanpage Lycoria để cập nhật ưu đãi mới nhé!",
                'type'    => 'text',
            ];
        }

        return [
            'content' => "Các mã giảm giá đang có tại Lycoria 🎁",
            'type'    => 'links',
            'items'   => $vouchers->map(function ($v) {
                // Format mô tả giảm giá
                if ($v->discount_type === 'percent') {
                    $discountText = "Giảm {$v->discount_value}%";
                    if ($v->max_discount) {
                        $discountText .= ' (tối đa ' . number_format($v->max_discount, 0, ',', '.') . 'đ)';
                    }
                } else {
                    $discountText = 'Giảm ' . number_format($v->discount_value, 0, ',', '.') . 'đ';
                }

                // Điều kiện
                $condition = $v->min_order_value > 0
                    ? 'Đơn từ ' . number_format($v->min_order_value, 0, ',', '.') . 'đ'
                    : 'Không giới hạn đơn tối thiểu';

                // Hạn dùng
                $expiry = $v->expires_at
                    ? 'HSD: ' . $v->expires_at->format('d/m/Y')
                    : 'Không giới hạn thời gian';

                return [
                    'label'   => "🏷️ {$v->code} — $discountText",
                    'subtext' => "$condition · $expiry",
                ];
            })->toArray(),
        ];
    }

    /**
     * Chi nhánh — query DB thật
     */
    private function handleBranchQuery(): array
    {
        $branches = CinemaBranch::select('name', 'address')->get();

        if ($branches->isEmpty()) {
            return [
                'content' => "Hiện chưa có thông tin chi nhánh. Bạn vui lòng liên hệ hotline 1800 6789 nhé!",
                'type'    => 'text',
            ];
        }

        return [
            'content' => "Hệ thống rạp Lycoria hiện có 📍",
            'type'    => 'links',
            'items'   => $branches->map(fn($b) => [
                'label'   => $b->name,
                'subtext' => $b->address ?? 'Đang cập nhật địa chỉ',
            ])->toArray(),
        ];
    }

    /**
     * Thành viên — hardcode vì data này không đổi thường xuyên
     */
    private function handleMembership(): array
    {
        $tiers = \App\Models\Membership::orderBy('min_points')->get();

        if ($tiers->isEmpty()) {
            return [
                'content' => "Lycoria có chương trình tích điểm đổi thưởng hấp dẫn! 🌟\nBạn liên hệ nhân viên để biết thêm chi tiết nhé.",
                'type'    => 'text',
            ];
        }

        return [
            'content' => "Chương trình thành viên Lycoria ⭐\n1 vé = 10–30 điểm tùy loại ghế",
            'type'    => 'links',
            'items'   => $tiers->map(fn($t) => [
                'label'   => match ($t->name) {
                    'Bronze' => "🥉 {$t->name}",
                    'Silver' => "🥈 {$t->name}",
                    'Gold'   => "🥇 {$t->name}",
                    default  => "⭐ {$t->name}",
                },
                'subtext' => 'Từ ' . number_format($t->min_points, 0, ',', '.') . ' điểm',
            ])->toArray(),
        ];
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    /**
     * ✅ Extract movie name từ user message
     * Strategy 1: DB-driven — tìm title nào nằm trong message (chính xác hơn, không cần parse)
     * Strategy 2: Trigger word parsing (fallback nếu DB không match)
     */
    private function extractMovieName(string $text): ?string
    {
        // Strategy 1: DB-driven — tìm title nào nằm trong message
        // Không cần parse, tự động handle mọi ký tự đặc biệt
        $movie = \App\Models\Movie::whereRaw(
                '? LIKE CONCAT(\'%\', LOWER(title), \'%\')', [$text]
            )
            ->orWhereRaw(
                '? LIKE CONCAT(\'%\', LOWER(original_title), \'%\')', [$text]
            )
            ->orderByRaw('LENGTH(title) DESC')
            ->value('title');

        if ($movie) return mb_strtolower($movie);

        // Strategy 2: Trigger word parsing (fallback)
        $triggers = [
            'phim ', 'xem ', 'chiếu phim ', 'lịch chiếu ', 'suất chiếu ',
            'review ', 'đánh giá ',
        ];
        $stopWords = [
            ' chiếu', ' lúc', ' mấy giờ', ' khi nào', ' ở đâu',
            ' hôm nay', ' ngày mai', ' cuối tuần',
            ' có hay', ' hay không', ' như thế nào',
        ];

        foreach ($triggers as $trigger) {
            $pos = mb_strpos($text, $trigger);
            if ($pos === false) continue;

            $after = mb_substr($text, $pos + mb_strlen($trigger));
            if (empty(trim($after))) continue;

            foreach ($stopWords as $stop) {
                $stopPos = mb_strpos($after, $stop);
                if ($stopPos !== false) {
                    $after = mb_substr($after, 0, $stopPos);
                }
            }

            $candidate = trim($after);
            if (mb_strlen($candidate) < 2) continue;

            $genericWords = ['nào', 'gì', 'hay', 'mới', 'đang', 'sắp'];
            if (in_array($candidate, $genericWords)) continue;

            return $candidate;
        }

        return null;
    }
}