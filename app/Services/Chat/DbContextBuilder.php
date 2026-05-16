<?php

namespace App\Services\Chat;

use App\Models\Movie;
use App\Models\CinemaBranch;
use App\Models\SeatTier;
use App\Models\Showtime;
use App\Models\Voucher;
use Carbon\Carbon;

/**
 * DbContextBuilder — Build plain text context from database for AI injection.
 * 
 * Always returns all 5 sections regardless of input message:
 *   - PRICING
 *   - NOW_SHOWING
 *   - COMING_SOON
 *   - BRANCHES
 *   - VOUCHERS
 * 
 * Format: Plain text (no markdown, no JSON) with pipe-separated values.
 */
class DbContextBuilder
{
    /**
     * Build complete database context with all sections.
     * Ignores input message and always returns full context.
     */
    public function build(string $message): string
    {
        $sections = [];
        
        $sections[] = $this->buildPricingSection();
        $sections[] = $this->buildNowShowingSection();
        $sections[] = $this->buildComingSoonSection();
        $sections[] = $this->buildBranchesSection();
        $sections[] = $this->buildVouchersSection();
        
        return implode("\n", $sections);
    }

    /**
     * Build PRICING section.
     * Format: Standard:{price}|VIP:{price}|Premium:{price}|Sweetbox:{price}
     */
    private function buildPricingSection(): string
    {
        $seatTiers = SeatTier::orderBy('price_multiplier')->get();
        
        // Get active showtime to fetch base_price
        $activeShowtime = Showtime::where('start_time', '>', now())
            ->orderBy('start_time')
            ->first();
        $basePrice = $activeShowtime?->base_price ?? 85000;
        
        $prices = [];
        foreach ($seatTiers as $tier) {
            $price = (int)($basePrice * $tier->price_multiplier);
            $prices[] = $tier->name . ':' . $price;
        }
        
        return '[PRICING]' . "\n" . implode('|', $prices);
    }

    /**
     * Build NOW_SHOWING section.
     * Max 5 movies, format: {stt}. {title}|{genre}|{score}|{duration}min|{lang_code}|{country_code}|{desc_short}|{booking_url}
     */
    private function buildNowShowingSection(): string
    {
        $movies = Movie::where('status', 'now_showing')
            ->with('genres', 'showtimes')
            ->orderByDesc('score')
            ->limit(5)
            ->get();
        
        $lines = ['[NOW_SHOWING]'];
        
        $index = 1;
        foreach ($movies as $movie) {
            $title = $movie->title;
            $genre = $movie->genres->first()?->name ?? '?';
            $score = $movie->score ? number_format($movie->score, 1) : '?';
            $duration = $movie->duration ?? '?';
            $langCode = $this->mapLanguageCode($movie->language);
            $countryCode = $this->mapCountryCode($movie->country);
            $descShort = $this->getDescriptionShort($movie);
            $bookingUrl = '/phim/' . $movie->slug . '/dat-ve';
            
            $line = "{$index}. {$title}|{$genre}|{$score}|{$duration}min|{$langCode}|{$countryCode}|{$descShort}|{$bookingUrl}";
            $lines[] = $line;
            $index++;
        }
        
        return implode("\n", $lines);
    }

    /**
     * Build COMING_SOON section.
     * Max 3 movies, format: {stt}. {title}|{genre}|{score}|{release_date}|{lang_code}|{country_code}|{desc_short}
     */
    private function buildComingSoonSection(): string
    {
        $movies = Movie::where('status', 'coming_soon')
            ->orderBy('release_date')
            ->limit(3)
            ->get();
        
        $lines = ['[COMING_SOON]'];
        
        $index = 1;
        foreach ($movies as $movie) {
            $title = $movie->title;
            $genre = $movie->genres->first()?->name ?? '?';
            $score = $movie->score ? number_format($movie->score, 1) : '?';
            $releaseDate = $movie->release_date?->format('d/m/Y') ?? '?';
            $langCode = $this->mapLanguageCode($movie->language);
            $countryCode = $this->mapCountryCode($movie->country);
            $descShort = $this->getDescriptionShort($movie);
            
            $line = "{$index}. {$title}|{$genre}|{$score}|{$releaseDate}|{$langCode}|{$countryCode}|{$descShort}";
            $lines[] = $line;
            $index++;
        }
        
        return implode("\n", $lines);
    }

    /**
     * Build BRANCHES section.
     * Format: {name}:{address_short}
     */
    private function buildBranchesSection(): string
    {
        $branches = CinemaBranch::select('name', 'address')->get();
        
        $lines = ['[BRANCHES]'];
        
        foreach ($branches as $branch) {
            $addressShort = mb_substr($branch->address, 0, 50);
            $line = $branch->name . ':' . $addressShort;
            $lines[] = $line;
        }
        
        return implode("\n", $lines);
    }

    /**
     * Build VOUCHERS section.
     * Format: {code}:{type}:{value}|min:{amount}|exp:{date or "none"}
     * Only valid vouchers: expires_at > now() OR expires_at null, used_count < usage_limit OR usage_limit null
     */
    private function buildVouchersSection(): string
    {
        $vouchers = Voucher::where(function ($q) {
                $q->where('expires_at', '>', now())
                  ->orWhereNull('expires_at');
            })
            ->where(function ($q) {
                $q->whereColumn('used_count', '<', 'usage_limit')
                  ->orWhereNull('usage_limit');
            })
            ->get();
        
        $lines = ['[VOUCHERS]'];
        
        foreach ($vouchers as $voucher) {
            $code = $voucher->code;
            $type = $voucher->discount_type === 'percent' ? 'pct' : 'fix';
            $value = (int)$voucher->discount_value;
            $minAmount = (int)$voucher->min_order_value;
            $expDate = $voucher->expires_at?->format('d/m/Y') ?? 'none';
            
            $line = "{$code}:{$type}:{$value}|min:{$minAmount}|exp:{$expDate}";
            $lines[] = $line;
        }
        
        return implode("\n", $lines);
    }

    /**
     * Get short description for a movie.
     * Priority: description_short > mb_substr(description, 0, 100).'...' > 'N/A'
     */
    private function getDescriptionShort(Movie $movie): string
    {
        if (!empty($movie->description_short)) {
            return $movie->description_short;
        }
        
        if (!empty($movie->description)) {
            return mb_substr($movie->description, 0, 100) . '...';
        }
        
        return 'N/A';
    }

    /**
     * Map language name to 2-letter code.
     * If not found in map, use first 3 characters uppercase.
     */
    private function mapLanguageCode(?string $language): string
    {
        $languageMap = [
            'Tiếng Anh' => 'EN',
            'Tiếng Việt' => 'VI',
            'Tiếng Hàn' => 'KR',
            'Tiếng Nhật' => 'JP',
            'Tiếng Pháp' => 'FR',
            'Tiếng Tây Ban Nha' => 'ES',
        ];
        
        if (!$language) {
            return '?';
        }
        
        if (isset($languageMap[$language])) {
            return $languageMap[$language];
        }
        
        return mb_strtoupper(mb_substr($language, 0, 3));
    }

    /**
     * Map country name to 2-letter code.
     * If not found in map, use first 3 characters uppercase.
     */
    private function mapCountryCode(?string $country): string
    {
        $countryMap = [
            'Hoa Kỳ' => 'US',
            'Việt Nam' => 'VN',
            'Hàn Quốc' => 'KR',
            'Nhật Bản' => 'JP',
            'Anh' => 'UK',
            'Pháp' => 'FR',
            'Trung Quốc' => 'CN',
            'Úc' => 'AU',
        ];
        
        if (!$country) {
            return '?';
        }
        
        if (isset($countryMap[$country])) {
            return $countryMap[$country];
        }
        
        return mb_strtoupper(mb_substr($country, 0, 3));
    }

    /**
     * Estimate tokens for dev logging.
     * Formula: mb_strlen(text) / 3
     */
    private function estimateTokens(string $text): int
    {
        return (int)(mb_strlen($text) / 3);
    }
}