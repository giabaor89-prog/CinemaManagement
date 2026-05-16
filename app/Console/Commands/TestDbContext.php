<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Chat\DbContextBuilder;

class TestDbContext extends Command
{
    protected $signature = 'test:dbcontext';
    protected $description = 'Test DbContextBuilder output';

    public function handle()
    {
        $builder = app(DbContextBuilder::class);
        $output = $builder->build('test');
        
        $this->info("=== DbContextBuilder Output ===\n");
        $this->line($output);
        
        $this->info("\n\n=== Statistics ===");
        $this->info("Total characters: " . mb_strlen($output));
        $this->info("Estimated tokens: " . ((int)(mb_strlen($output) / 3)));
        
        // Check sections
        $sections = ['[PRICING]', '[NOW_SHOWING]', '[COMING_SOON]', '[BRANCHES]', '[VOUCHERS]'];
        $this->info("\n=== Sections Check ===");
        foreach ($sections as $section) {
            $has = str_contains($output, $section) ? '✓' : '✗';
            $this->line("$has $section");
        }
    }
}
