<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class MovieDescriptionShortSeeder extends Seeder
{
    /**
     * Run the seeder to populate description_short for all movies.
     */
    public function run(): void
    {
        $movies = Movie::all();
        $localaiUrl = config('services.localai.url') . '/generate';
        $totalCount = 0;
        $fallbackCount = 0;

        foreach ($movies as $movie) {
            // a. Check if description_short needs reprocessing
            if (!empty($movie->description_short)) {
                // Kiểm tra có chứa pattern xấu không
                $isBad = str_contains($movie->description_short, '(Translation:')
                      || str_contains($movie->description_short, 'Summary:')
                      || str_contains($movie->description_short, 'Here is')
                      || mb_strlen($movie->description_short) > 400;

                if (!$isBad) {
                    $this->command->info(
                        "⊘ {$movie->title}: already filled (clean)"
                    );
                    continue;
                }

                // Có pattern xấu → xóa và xử lý lại
                $this->command->warn(
                    "↺ {$movie->title}: bad format detected, reprocessing..."
                );
                $movie->update(['description_short' => null]);
            }

            // b. Skip if description is empty
            if (empty($movie->description)) {
                $this->command->warn("⊘ {$movie->title}: no description to process");
                continue;
            }

            try {
                // c. Call LocalAI /generate endpoint (bypasses system prompt)
                $payload = [
                    'prompt'      => "English summary (2 sentences, max 40 words, "
                                   . "no prefix, no label, start directly):\n"
                                   . "Movie: {$movie->description}\n"
                                   . "Summary:",
                    'max_length'  => 100,
                    'temperature' => 0.2,
                    'top_p'       => 0.85,
                ];

                $response = Http::timeout(60)->post($localaiUrl, $payload);
                
                if ($response->successful()) {
                    // d. Get response from generated_text and clean it
                    $result = trim($response->json('generated_text') ?? '');
                    $result = $this->cleanResult($result);

                    if (!empty($result)) {
                        // e. Check token count (estimated)
                        $estimatedTokens = (int)(mb_strlen($result) / 3);

                        if ($estimatedTokens <= 60) {
                            // Token count OK, save directly
                            $movie->update(['description_short' => $result]);
                            $this->command->info("✓ {$movie->title}: {$estimatedTokens} token");
                            $totalCount++;
                        } else {
                            // f. Token > 60: extract first 2 sentences
                            $shortened = $this->extractFirstTwoSentences($result);
                            $movie->update(['description_short' => $shortened]);
                            $this->command->comment("✓ {$movie->title}: {$estimatedTokens} token (shortened)");
                            $totalCount++;
                        }
                    } else {
                        // Empty response, use fallback
                        $fallback = $this->extractFirstTwoSentences($movie->description);
                        $movie->update(['description_short' => $fallback]);
                        $this->command->warn("✗ {$movie->title}: fallback used");
                        $fallbackCount++;
                    }
                } else {
                    // g. HTTP call failed, use fallback
                    $fallback = $this->extractFirstTwoSentences($movie->description);
                    $movie->update(['description_short' => $fallback]);
                    $this->command->warn("✗ {$movie->title}: fallback used (HTTP error)");
                    $fallbackCount++;
                }
            } catch (\Exception $e) {
                // Exception during request, use fallback
                $fallback = $this->extractFirstTwoSentences($movie->description);
                $movie->update(['description_short' => $fallback]);
                $this->command->error("✗ {$movie->title}: fallback used (Exception: {$e->getMessage()})");
                $fallbackCount++;
            }

            // h. Sleep 1 second to avoid overloading model
            sleep(1);
        }

        // Summary
        $this->command->info("\n=== Summary ===");
        $this->command->info("Total processed: " . ($totalCount + $fallbackCount));
        $this->command->info("Successfully summarized: {$totalCount}");
        $this->command->info("Fallback used: {$fallbackCount}");
    }

    /**
     * Extract first 2 sentences from text using regex.
     * Splits by sentence delimiters: . ! ?
     */
    private function extractFirstTwoSentences(string $text): string
    {
        $sentences = preg_split('/(?<=[.!?])\s+/u', $text);
        $firstTwo = array_slice($sentences, 0, 2);
        return implode(' ', $firstTwo);
    }

    /**
     * Clean result from model by removing common prefixes and extra sections.
     * Model Q4 often adds "(Translation:...)" or "Summary:" prefix.
     */
    private function cleanResult(string $text): string
    {
        // Xóa các prefix thường gặp từ model Q4
        $prefixes = [
            '/^\(Translation:.*?\)\s*/su',   // (Translation: ...)
            '/^Translation:\s*/iu',           // Translation:
            '/^Summary:\s*/iu',               // Summary:
            '/^Here is.*?:\s*/iu',            // Here is a summary:
            '/^The summary.*?:\s*/iu',        // The summary is:
            '/^\n+/',                          // newline đầu
        ];

        foreach ($prefixes as $pattern) {
            $text = preg_replace($pattern, '', $text);
        }

        // Xóa phần "\n\nSummary:..." nếu model sinh thêm đoạn thứ 2
        $parts = preg_split('/\n\n+/', trim($text));
        $text = $parts[0] ?? $text;

        return trim($text);
    }
}
