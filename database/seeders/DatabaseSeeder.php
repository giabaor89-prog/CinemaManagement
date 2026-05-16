<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;


// không còn sử dụng do đây là Fake data phục vụ test, không phải data thật
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('vi_VN');

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        $this->cleanDatabase();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->seedRoles();
        $this->seedMemberships();
        $this->seedGenres();
        $this->seedActors();
        $this->seedSeatTypes();
        $this->seedSeatTiers();
        $this->seedBranches();
        $this->seedUsers($faker);
        $this->seedMovies();
        $this->seedMovieRelations();
        $this->seedRoomsAndSeats();
        
        // Seed services với category
        $this->call(ServiceSeeder::class);

        // Seed movie descriptions in English
        $this->call(MovieDescriptionShortSeeder::class);

        $this->command->info('✅ Seeding hoàn tất!');
    }

    // ════════════════════════════════════════════════════════
    private function cleanDatabase(): void
    {
        $tables = [
            'transactions', 'invoice_details', 'invoices',
            'showtimes',
            'screening_rooms',
            'media_galleries', 'movie_actor', 'movie_genre',
            'movies', 'actors', 'genres',
            'attendances', 'users',
            'cinema_branches',
            'seat_tiers', 'seat_types',
            'vouchers', 'services',
            'memberships', 'roles',
        ];
        foreach ($tables as $table) {
            DB::table($table)->truncate();
        }
    }

    // ════════════════════════════════════════════════════════
    private function seedRoles(): void
    {
        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'owner'],
            ['id' => 2, 'name' => 'manager'],
            ['id' => 3, 'name' => 'staff'],
            ['id' => 4, 'name' => 'customer'],
        ]);
        $this->command->line('  → roles done');
    }

    // ════════════════════════════════════════════════════════
    private function seedMemberships(): void
    {
        DB::table('memberships')->insert([
            ['id' => 1, 'name' => 'Bronze', 'min_points' => 0],
            ['id' => 2, 'name' => 'Silver', 'min_points' => 500],
            ['id' => 3, 'name' => 'Gold',   'min_points' => 2000],
        ]);
        $this->command->line('  → memberships done');
    }

    // ════════════════════════════════════════════════════════
    private function seedGenres(): void
    {
        $genres = [
            'Hành động', 'Kinh dị', 'Hài hước', 'Lãng mạn',
            'Khoa học viễn tưởng', 'Hoạt hình', 'Tâm lý', 'Phiêu lưu',
            'Tiểu sử', 'Sử thi',
        ];
        $rows = [];
        foreach ($genres as $i => $name) {
            $rows[] = ['id' => $i + 1, 'name' => $name, 'slug' => Str::slug($name)];
        }
        DB::table('genres')->insert($rows);
        $this->command->line('  → genres done');
    }

    // ════════════════════════════════════════════════════════
    private function seedActors(): void
    {
        DB::table('actors')->insert([
            ['id' =>  1, 'name' => 'Timothée Chalamet',   'portrait_url' => 'https://image.tmdb.org/t/p/w185/BE2sdjpgsa2rNTFa66f7upkaOP.jpg'],
            ['id' =>  2, 'name' => 'Zendaya',             'portrait_url' => 'https://image.tmdb.org/t/p/w185/eoWAFGSuAx5JqO4mFAFqhFa4eV6.jpg'],
            ['id' =>  3, 'name' => 'Cillian Murphy',      'portrait_url' => 'https://image.tmdb.org/t/p/w185/dm6V24NjjvjMiCtbMkc8Y2WPm2e.jpg'],
            ['id' =>  4, 'name' => 'Emily Blunt',         'portrait_url' => 'https://image.tmdb.org/t/p/w185/IFPOWkPl7EUnCDHVuMW3OXGzRe.jpg'],
            ['id' =>  5, 'name' => 'Ryan Reynolds',       'portrait_url' => 'https://image.tmdb.org/t/p/w185/4SYTH5FdB8sM2CR0gEl9mzgBlqS.jpg'],
            ['id' =>  6, 'name' => 'Hugh Jackman',        'portrait_url' => 'https://image.tmdb.org/t/p/w185/ouPpmXm7RW3ssq5VHXPhbU0IFOT.jpg'],
            ['id' =>  7, 'name' => 'Amy Poehler',         'portrait_url' => 'https://image.tmdb.org/t/p/w185/rwmvRonpluV6dCPiQissYrchvSD.jpg'],
            ['id' =>  8, 'name' => 'Maya Hawke',          'portrait_url' => 'https://image.tmdb.org/t/p/w185/6gWRW83OjW7APcIXUGxBRxSMDBO.jpg'],
            ['id' =>  9, 'name' => 'Cailee Spaeny',       'portrait_url' => 'https://image.tmdb.org/t/p/w185/b33nnKl1GSFbao4l3fZDDqsMx0F.jpg'],
            ['id' => 10, 'name' => 'Rebecca Ferguson',    'portrait_url' => 'https://image.tmdb.org/t/p/w185/lJloTOheuQSirSLXNA3JHsrMNfH.jpg'],
            ['id' => 11, 'name' => 'Tom Hanks',           'portrait_url' => 'https://image.tmdb.org/t/p/w185/xndWFsBlClOJFRdhSt4NBwiPq2o.jpg'],
            ['id' => 12, 'name' => 'Leonardo DiCaprio',  'portrait_url' => 'https://image.tmdb.org/t/p/w185/wo2hJpn04vbtmh0B9utCFdsQhxM.jpg'],
            ['id' => 13, 'name' => 'Scarlett Johansson', 'portrait_url' => 'https://image.tmdb.org/t/p/w185/6NsMbJXRlDZuDzatN2akFdGuTvx.jpg'],
            ['id' => 14, 'name' => 'Robert Downey Jr.',  'portrait_url' => 'https://image.tmdb.org/t/p/w185/5qHNjhtjMD4YWH3UP0rm4tKwxCL.jpg'],
            ['id' => 15, 'name' => 'Chris Evans',         'portrait_url' => 'https://image.tmdb.org/t/p/w185/3bOGNsHlrswhyW79uvIHH1V43JI.jpg'],
            ['id' => 16, 'name' => 'Anne Hathaway',       'portrait_url' => 'https://image.tmdb.org/t/p/w185/tLelKoPNiyJCSEBVK4cV54DLvYd.jpg'],
            ['id' => 17, 'name' => 'Matthew McConaughey','portrait_url' => 'https://image.tmdb.org/t/p/w185/wJiGedOCZhwmx9DezY8uwbNxmAY.jpg'],
            ['id' => 18, 'name' => 'Margot Robbie',       'portrait_url' => 'https://image.tmdb.org/t/p/w185/euDPyqLnuwaWMHajcU3oZ9uZezR.jpg'],
            ['id' => 19, 'name' => 'Ryan Gosling',        'portrait_url' => 'https://image.tmdb.org/t/p/w185/lyUyVARjnrrjMoBMLBxYQlp6FXp.jpg'],
            ['id' => 20, 'name' => 'Emma Stone',          'portrait_url' => 'https://image.tmdb.org/t/p/w185/p18SsRBkIKbHFHjuvYvl9MFnMfu.jpg'],
            ['id' => 21, 'name' => 'Keanu Reeves',        'portrait_url' => 'https://image.tmdb.org/t/p/w185/4D0PpNI0kmP58hgrwGC3wCjxhnm.jpg'],
            ['id' => 22, 'name' => 'Christian Bale',      'portrait_url' => 'https://image.tmdb.org/t/p/w185/3Lpze9DMFnSoIZa0WK3p3dAlE6o.jpg'],
            ['id' => 23, 'name' => 'Heath Ledger',        'portrait_url' => 'https://image.tmdb.org/t/p/w185/5Y9HnYYa9jF4NunY9lSgJGjSe8E.jpg'],
            ['id' => 24, 'name' => 'Austin Butler',       'portrait_url' => 'https://image.tmdb.org/t/p/w185/7FBqUgpbZKYvPHXiZ3KiAaadnVW.jpg'],
            ['id' => 25, 'name' => 'Pedro Pascal',        'portrait_url' => 'https://image.tmdb.org/t/p/w185/nSSiQ5tbRJgCXFwU2Q0BFOHY6MJ.jpg'],
        ]);
        $this->command->line('  → actors done');
    }

    // ════════════════════════════════════════════════════════
    private function seedSeatTypes(): void
    {
        DB::table('seat_types')->insert([
            ['id' => 1, 'name' => 'aisle'],
            ['id' => 2, 'name' => 'single'],
            ['id' => 3, 'name' => 'double'],
        ]);
        $this->command->line('  → seat_types done');
    }

    // ════════════════════════════════════════════════════════
    private function seedSeatTiers(): void
    {
        DB::table('seat_tiers')->insert([
            ['id' => 1, 'name' => 'Standard', 'price_multiplier' => 1.00],
            ['id' => 2, 'name' => 'VIP',      'price_multiplier' => 1.20],
            ['id' => 3, 'name' => 'Premium',  'price_multiplier' => 1.50],
            ['id' => 4, 'name' => 'Sweetbox', 'price_multiplier' => 2.00],
        ]);
        $this->command->line('  → seat_tiers done');
    }

    // ════════════════════════════════════════════════════════
    private function seedBranches(): void
    {
        DB::table('cinema_branches')->insert([
            [
                'id' => 1, 'name' => 'Lycoria Landmark 81', 'slug' => 'landmark-81',
                'address' => '720A Điện Biên Phủ, P.22, Bình Thạnh, TP.HCM',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'id' => 2, 'name' => 'Lycoria Vincom Center', 'slug' => 'vincom-center',
                'address' => '72 Lê Thánh Tôn, Bến Nghé, Quận 1, TP.HCM',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
        $this->command->line('  → cinema_branches done');
    }

    // ════════════════════════════════════════════════════════
    private function seedUsers(\Faker\Generator $faker): void
    {
        DB::table('users')->insert([
            [
                'role_id' => 1, 'membership_id' => null, 'branch_id' => null,
                'name' => 'Lycoria Owner', 'email' => 'admin@lycoria.com',
                'password' => Hash::make('password'), 'avatar_url' => null,
                'points' => 9999, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'role_id' => 4, 'membership_id' => 1, 'branch_id' => null,
                'name' => 'Customer-1', 'email' => 'customer@gmail.com',
                'password' => Hash::make('password'), 'avatar_url' => null,
                'points' => 620, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'role_id' => 3, 'membership_id' => null, 'branch_id' => 1,
                'name' => 'Staff-1', 'email' => 'staff@gmail.com',
                'password' => Hash::make('123456'), 'avatar_url' => null,
                'points' => 120, 'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
        $this->command->line('  → users done');
    }

    // ════════════════════════════════════════════════════════
    private function seedMovies(): void
    {
        $now = now();

        $movies = [
            // ══ 5 phim gốc (now_showing) ══════════════════════════
            [
                'id' => 1, 'title' => 'Dune: Part Two', 'original_title' => 'Dune: Part Two',
                'slug' => 'dune-part-two', 'release_date' => '2024-03-01', 'status' => 'now_showing',
                'duration' => 166, 'rating_age' => 'T13', 'score' => 8.5, 'vote_count' => 284000,
                'description' => 'Paul Atreides liên minh với người Fremen để tiến hành cuộc chiến trả thù chống lại những kẻ đã tiêu diệt gia đình anh.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Denis Villeneuve',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/d5NXSklXo0qyIYkgV94XAgMIckC.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=Way9nt4_4SE',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/xOMo8BRK7PfcJv9JCnx7s5hj0PX.jpg',
            ],
            [
                'id' => 2, 'title' => 'Oppenheimer', 'original_title' => 'Oppenheimer',
                'slug' => 'oppenheimer', 'release_date' => '2023-07-21', 'status' => 'now_showing',
                'duration' => 180, 'rating_age' => 'T16', 'score' => 8.9, 'vote_count' => 512000,
                'description' => 'Câu chuyện về J. Robert Oppenheimer — cha đẻ của bom nguyên tử và Dự án Manhattan.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Christopher Nolan',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/ptpr0kGAckfQkJeJIt8st5dglvd.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=uYPbbksJxIg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/rLb2cwF3Pazuxaj0sRXQ037tGI1.jpg',
            ],
            [
                'id' => 3, 'title' => 'Deadpool & Wolverine', 'original_title' => 'Deadpool & Wolverine',
                'slug' => 'deadpool-wolverine', 'release_date' => '2024-07-26', 'status' => 'now_showing',
                'duration' => 127, 'rating_age' => 'T16', 'score' => 7.8, 'vote_count' => 198000,
                'description' => 'Deadpool và Wolverine hợp tác trong một nhiệm vụ bất khả thi để cứu vũ trụ Marvel.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Shawn Levy',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/8cdWjvZQUExUUTzyp4t6EDMubfO.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=kNYALIuFMhg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/yDHYTfA3R0jFYba16jBB1ef8oIt.jpg',
            ],
            [
                'id' => 4, 'title' => 'Inside Out 2', 'original_title' => 'Inside Out 2',
                'slug' => 'inside-out-2', 'release_date' => '2024-06-14', 'status' => 'now_showing',
                'duration' => 100, 'rating_age' => 'P', 'score' => 7.9, 'vote_count' => 321000,
                'description' => 'Riley bước vào tuổi thiếu niên với những cảm xúc hoàn toàn mới.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Kelsey Mann',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/vpnVM9B6NMmQpWeZvzLvDESb2QY.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=LEjhY15eCx0',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/xg27NrXi7VXCGUr7MlQ3utKXljN.jpg',
            ],
            [
                'id' => 5, 'title' => 'Alien: Romulus', 'original_title' => 'Alien: Romulus',
                'slug' => 'alien-romulus', 'release_date' => '2024-08-16', 'status' => 'now_showing',
                'duration' => 119, 'rating_age' => 'T18', 'score' => 7.3, 'vote_count' => 156000,
                'description' => 'Nhóm thực dân trẻ đối mặt với sinh vật ngoài hành tinh nguy hiểm trên một trạm không gian bỏ hoang.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Fede Álvarez',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/b33nnKl1GSFbao4l3fZDDqsMx0F.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=YohjJjIWRlM',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/9SSEUrSqhljBMzRe4aBTh17rUaC.jpg',
            ],

            // ══ 25 phim mới ═══════════════════════════════════════
            // -- 20 now_showing --
            [
                'id' => 6, 'title' => 'Interstellar', 'original_title' => 'Interstellar',
                'slug' => 'interstellar', 'release_date' => '2014-11-07', 'status' => 'now_showing',
                'duration' => 169, 'rating_age' => 'P', 'score' => 8.6, 'vote_count' => 2100000,
                'description' => 'Một nhóm phi hành gia du hành qua lỗ sâu đục để tìm hành tinh mới có thể cứu nhân loại.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Christopher Nolan',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=zSWdZVtXT7E',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/xJHokMbljvjADYdit5fK5VQsXEG.jpg',
            ],
            [
                'id' => 7, 'title' => 'The Dark Knight', 'original_title' => 'The Dark Knight',
                'slug' => 'the-dark-knight', 'release_date' => '2008-07-18', 'status' => 'now_showing',
                'duration' => 152, 'rating_age' => 'T13', 'score' => 9.0, 'vote_count' => 2700000,
                'description' => 'Batman đối đầu với Joker — tên tội phạm hỗn loạn đang đẩy Gotham vào bờ vực diệt vong.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Christopher Nolan',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=EXeTwQWrcwY',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/hkBaDkMWbLaf8B1lsWsKX7Ew3Xq.jpg',
            ],
            [
                'id' => 8, 'title' => 'Inception', 'original_title' => 'Inception',
                'slug' => 'inception', 'release_date' => '2010-07-16', 'status' => 'now_showing',
                'duration' => 148, 'rating_age' => 'T13', 'score' => 8.8, 'vote_count' => 2300000,
                'description' => 'Một tên trộm chuyên đánh cắp bí mật từ tâm trí người khác trong giấc mơ nhận nhiệm vụ nguy hiểm nhất cuộc đời.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Christopher Nolan',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=YoHD9XEInc0',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/s2bT29y0ngXxxu2IA8AOzzXTRhd.jpg',
            ],
            [
                'id' => 9, 'title' => 'Avengers: Endgame', 'original_title' => 'Avengers: Endgame',
                'slug' => 'avengers-endgame', 'release_date' => '2019-04-26', 'status' => 'now_showing',
                'duration' => 181, 'rating_age' => 'T13', 'score' => 8.4, 'vote_count' => 1200000,
                'description' => 'Các Avengers còn sống tập hợp để đảo ngược hành động của Thanos và khôi phục vũ trụ.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Anthony & Joe Russo',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/or06FN3Dka5tukK1e9sl16pB3iy.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=TcMBFSGVi1c',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/7RyHsO4yDXtBv1zUU3mTpHeQ0d5.jpg',
            ],
            [
                'id' => 10, 'title' => 'Parasite', 'original_title' => '기생충',
                'slug' => 'parasite', 'release_date' => '2019-05-30', 'status' => 'now_showing',
                'duration' => 132, 'rating_age' => 'T18', 'score' => 8.5, 'vote_count' => 850000,
                'description' => 'Kế hoạch của gia đình nhà Kim thâm nhập vào gia đình giàu có Park dần trở nên phức tạp theo những cách không ngờ tới.',
                'language' => 'Tiếng Hàn', 'country' => 'Hàn Quốc', 'director' => 'Bong Joon-ho',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=5xH0HfJHsaY',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/TU9NIjwzjoKPwQHoHshkFcQUCG.jpg',
            ],
            [
                'id' => 11, 'title' => 'Joker', 'original_title' => 'Joker',
                'slug' => 'joker', 'release_date' => '2019-10-04', 'status' => 'now_showing',
                'duration' => 122, 'rating_age' => 'T18', 'score' => 8.4, 'vote_count' => 1100000,
                'description' => 'Arthur Fleck — một người hề thất bại ở Gotham — từ từ hóa điên và trở thành Joker huyền thoại.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Todd Phillips',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/udDclJoHjfjb8Ekgsd4FDteOkCU.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=zAGVQLHvwOY',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/n6bUvigpRFqSwmPp1ZIr5bZyvBY.jpg',
            ],
            [
                'id' => 12, 'title' => 'Spider-Man: No Way Home', 'original_title' => 'Spider-Man: No Way Home',
                'slug' => 'spider-man-no-way-home', 'release_date' => '2021-12-17', 'status' => 'now_showing',
                'duration' => 148, 'rating_age' => 'T13', 'score' => 8.2, 'vote_count' => 950000,
                'description' => 'Peter Parker nhờ Doctor Strange thực hiện phép thuật làm mọi người quên danh tính Spider-Man, dẫn đến hậu quả ngoài tưởng tượng.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Jon Watts',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=JfVOs4VSpmA',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/iQFcwSGbZXMkeyKrxbPnwnRo5fl.jpg',
            ],
            [
                'id' => 13, 'title' => 'Top Gun: Maverick', 'original_title' => 'Top Gun: Maverick',
                'slug' => 'top-gun-maverick', 'release_date' => '2022-05-27', 'status' => 'now_showing',
                'duration' => 131, 'rating_age' => 'T13', 'score' => 8.3, 'vote_count' => 720000,
                'description' => 'Pete "Maverick" Mitchell trở lại huấn luyện các phi công tiêm kích cho một nhiệm vụ đặc biệt nguy hiểm.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Joseph Kosinski',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/62HCnUTziyWcpDaBO2i1DX17ljH.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=qSqVVswa420',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/AkB2HqCOZHB0SfmLdMbXf2gFAB8.jpg',
            ],
            [
                'id' => 14, 'title' => 'La La Land', 'original_title' => 'La La Land',
                'slug' => 'la-la-land', 'release_date' => '2016-12-09', 'status' => 'now_showing',
                'duration' => 128, 'rating_age' => 'P', 'score' => 8.0, 'vote_count' => 690000,
                'description' => 'Mia — diễn viên đang tranh đấu — và Sebastian — nhạc sĩ jazz — yêu nhau giữa thành phố Los Angeles đầy mộng mơ.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Damien Chazelle',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/uDO8zWDhfWwoFdKS4fzkUJt0Rf0.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=0pdqf4P9MB8',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/nadTlnTE6DdgmYsN4iCBMGIGfbE.jpg',
            ],
            [
                'id' => 15, 'title' => 'The Batman', 'original_title' => 'The Batman',
                'slug' => 'the-batman', 'release_date' => '2022-03-04', 'status' => 'now_showing',
                'duration' => 176, 'rating_age' => 'T16', 'score' => 7.8, 'vote_count' => 640000,
                'description' => 'Năm thứ hai của Batman ở Gotham — thám tử bóng tối phải đối phó với kẻ phản diện The Riddler đang để lại hàng loạt thông điệp bí ẩn.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Matt Reeves',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/74xTEgt7R36Fpooo50r9T25onhq.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=mqqft2x_Aa4',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/5P8SmMzSAD23c5cpbygNzFMT1YJ.jpg',
            ],
            [
                'id' => 16, 'title' => 'Barbie', 'original_title' => 'Barbie',
                'slug' => 'barbie', 'release_date' => '2023-07-21', 'status' => 'now_showing',
                'duration' => 114, 'rating_age' => 'P', 'score' => 6.9, 'vote_count' => 840000,
                'description' => 'Barbie và Ken rời Barbieland để khám phá thế giới thực sau khi Barbie trải qua một cuộc khủng hoảng hiện sinh.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Greta Gerwig',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/iuFNMS8vlbCGKwJosepBSIHBqOH.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=pBk4NYhWNMM',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/nHf61UzkfFno5X1ofIjWpbVqizp.jpg',
            ],
            [
                'id' => 17, 'title' => 'John Wick: Chapter 4', 'original_title' => 'John Wick: Chapter 4',
                'slug' => 'john-wick-chapter-4', 'release_date' => '2023-03-24', 'status' => 'now_showing',
                'duration' => 169, 'rating_age' => 'T18', 'score' => 7.7, 'vote_count' => 580000,
                'description' => 'John Wick tìm ra con đường đánh bại Hội Đồng Tối Cao. Nhưng trước khi giành lại tự do, ông phải đối mặt với kẻ thù mới.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Chad Stahelski',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/vZloFAK7NmvMGKE7VkF5UHaz0I.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=qEVUtrk8_B4',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/zcMqkBQDzF9XAMq4BdI1MkBOlzW.jpg',
            ],
            [
                'id' => 18, 'title' => 'Avatar: The Way of Water', 'original_title' => 'Avatar: The Way of Water',
                'slug' => 'avatar-the-way-of-water', 'release_date' => '2022-12-16', 'status' => 'now_showing',
                'duration' => 192, 'rating_age' => 'T13', 'score' => 7.6, 'vote_count' => 760000,
                'description' => 'Jake Sully và Neytiri phải chạy trốn cùng gia đình và khám phá các vùng đất của người Metkayina trên Pandora.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'James Cameron',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/t6HIqrRAclMCA60NsSmeqe9RmNV.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=a8Gx8wiNbs8',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/s16H6tpK2utvwpazeGkIpMv1uXW.jpg',
            ],
            [
                'id' => 19, 'title' => 'Killers of the Flower Moon', 'original_title' => 'Killers of the Flower Moon',
                'slug' => 'killers-of-the-flower-moon', 'release_date' => '2023-10-20', 'status' => 'now_showing',
                'duration' => 206, 'rating_age' => 'T16', 'score' => 7.6, 'vote_count' => 330000,
                'description' => 'Những vụ giết người bí ẩn xảy ra trong cộng đồng người Osage giàu dầu mỏ ở Oklahoma trong thập niên 1920.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Martin Scorsese',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/dB6Krk806zeqd0YNp2ngQ9zXteH.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=EP34Yoxs3FQ',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/1X7vow16X7CnCoexXh4H4F2yDJv.jpg',
            ],
            [
                'id' => 20, 'title' => 'Poor Things', 'original_title' => 'Poor Things',
                'slug' => 'poor-things', 'release_date' => '2023-09-01', 'status' => 'now_showing',
                'duration' => 141, 'rating_age' => 'T18', 'score' => 7.8, 'vote_count' => 380000,
                'description' => 'Bella Baxter — người phụ nữ được phục sinh với bộ não của một đứa trẻ — chạy trốn cùng một luật sư phóng túng để khám phá thế giới.',
                'language' => 'Tiếng Anh', 'country' => 'Anh', 'director' => 'Yorgos Lanthimos',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/kCowwLKxEICd1P4vFr4NGFQPYP6.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=RlbR5N6veqw',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/7lyBcpYB0Qt8gYhXYaEZUNlkFoa.jpg',
            ],
            [
                'id' => 21, 'title' => 'Wonka', 'original_title' => 'Wonka',
                'slug' => 'wonka', 'release_date' => '2023-12-15', 'status' => 'now_showing',
                'duration' => 116, 'rating_age' => 'P', 'score' => 7.2, 'vote_count' => 410000,
                'description' => 'Câu chuyện về thời thanh niên của Willy Wonka — nhà làm sô-cô-la tài năng nhất thế giới — trước khi ông mở nhà máy kẹo nổi tiếng.',
                'language' => 'Tiếng Anh', 'country' => 'Anh', 'director' => 'Paul King',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/qhb1qOilapbapxWQn9sMtVkVtGp.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=otNh9bTjXWg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/hZQv9HBQBHQ0MELjKGlCfMxqIV4.jpg',
            ],
            [
                'id' => 22, 'title' => 'Elvis', 'original_title' => 'Elvis',
                'slug' => 'elvis', 'release_date' => '2022-06-24', 'status' => 'now_showing',
                'duration' => 159, 'rating_age' => 'T13', 'score' => 7.3, 'vote_count' => 420000,
                'description' => 'Cuộc đời và âm nhạc của Elvis Presley qua lăng kính mối quan hệ phức tạp với người quản lý của ông.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Baz Luhrmann',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/lP4oAzm6UrOla0P9b9F1TbJFHoR.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=B_SIC-8aHBg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/3ybHDu3YDB3V6JQbFfTdsa8BZKK.jpg',
            ],
            [
                'id' => 23, 'title' => 'The Menu', 'original_title' => 'The Menu',
                'slug' => 'the-menu', 'release_date' => '2022-11-18', 'status' => 'now_showing',
                'duration' => 106, 'rating_age' => 'T16', 'score' => 7.2, 'vote_count' => 480000,
                'description' => 'Một cặp đôi du hành đến đảo để ăn tại nhà hàng độc quyền của đầu bếp nổi tiếng, chỉ để phát hiện thực đơn bí ẩn đầy kinh dị.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Mark Mylod',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/v8oF5uxBqg0a5f3LMtJGTVUiIJt.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=GXIo12EOPEM',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/aRmsHer5HkuJIjmfHDPjxFNRIIq.jpg',
            ],
            [
                'id' => 24, 'title' => 'Guardians of the Galaxy Vol. 3', 'original_title' => 'Guardians of the Galaxy Vol. 3',
                'slug' => 'guardians-of-the-galaxy-vol-3', 'release_date' => '2023-05-05', 'status' => 'now_showing',
                'duration' => 150, 'rating_age' => 'T13', 'score' => 7.9, 'vote_count' => 690000,
                'description' => 'Rocket phải đối mặt với quá khứ đau thương khi nhóm Guardians lên đường giải cứu anh khỏi tay High Evolutionary.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'James Gunn',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/r2J02Z2OpNTctfOSN1Ydgii51I3.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=JtzO6I2UDrg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/5YZbUmjbMa3ClvSW1Wj3D6XGkVA.jpg',
            ],
            [
                'id' => 25, 'title' => 'The Last of Us', 'original_title' => 'The Last of Us',
                'slug' => 'the-last-of-us', 'release_date' => '2024-01-15', 'status' => 'now_showing',
                'duration' => 138, 'rating_age' => 'T18', 'score' => 8.8, 'vote_count' => 390000,
                'description' => 'Joel — một tay buôn lậu chai lỳ — được giao nhiệm vụ đưa cô bé Ellie qua lãnh thổ tàn bạo của nước Mỹ hậu tận thế.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Craig Mazin',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/uKvVjHNqB5VmOrdxqAt2F7J78ED.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=uLtkt8BonwM',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/9Y7lGVMWVpEtFwSrBvnIBDnFhpW.jpg',
            ],

            // -- 5 coming_soon --
            [
                'id' => 26, 'title' => 'Thunderbolts*', 'original_title' => 'Thunderbolts*',
                'slug' => 'thunderbolts', 'release_date' => '2025-05-02', 'status' => 'coming_soon',
                'duration' => 127, 'rating_age' => 'T13', 'score' => null, 'vote_count' => 0,
                'description' => 'Một nhóm siêu anh hùng phản diện và lính đánh thuê của chính phủ tập hợp để thực hiện một nhiệm vụ tưởng như không thể.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Jake Schreier',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/m9EtP1Yrzv6v7dMaC9S4Vdl0Toj.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=_e_4LqTiqB8',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/2Nti3gYAX513wvrbECN1HnErlCk.jpg',
            ],
            [
                'id' => 27, 'title' => 'Mission: Impossible – The Final Reckoning', 'original_title' => 'Mission: Impossible – The Final Reckoning',
                'slug' => 'mission-impossible-final-reckoning', 'release_date' => '2025-05-23', 'status' => 'coming_soon',
                'duration' => null, 'rating_age' => 'T13', 'score' => null, 'vote_count' => 0,
                'description' => 'Phần cuối của loạt phim Mission: Impossible — Ethan Hunt đối mặt với mối đe dọa lớn nhất từ trước đến nay.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Christopher McQuarrie',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/z53D72EAOxGRqdr7KXXWp9dJiDe.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=bZ7UMaHJDnk',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/b9WFjHEQiNqTxmYnXOIbZRoM0Cc.jpg',
            ],
            [
                'id' => 28, 'title' => 'Superman', 'original_title' => 'Superman',
                'slug' => 'superman-2025', 'release_date' => '2025-07-11', 'status' => 'coming_soon',
                'duration' => null, 'rating_age' => 'T13', 'score' => null, 'vote_count' => 0,
                'description' => 'Phiên bản khởi đầu lại của vũ trụ DC dưới tay James Gunn — Clark Kent cân bằng giữa di sản Kryptonian và sứ mệnh anh hùng.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'James Gunn',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/iADeALGlMPEaR7LfxE2VqQ6LQBk.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=oB_9FNz5kyM',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/dCFkpDFfOlSgqT8QBL2e2z0MHNM.jpg',
            ],
            [
                'id' => 29, 'title' => 'Jurassic World Rebirth', 'original_title' => 'Jurassic World Rebirth',
                'slug' => 'jurassic-world-rebirth', 'release_date' => '2025-07-02', 'status' => 'coming_soon',
                'duration' => null, 'rating_age' => 'T13', 'score' => null, 'vote_count' => 0,
                'description' => 'Năm năm sau thảm họa Jurassic World, nhân loại học cách sống chung với loài khủng long — cho đến khi mọi thứ một lần nữa mất kiểm soát.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Gareth Edwards',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/tkBCiWQnIsaMJYbFkDc7p1vz3VE.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=qKdpKY-mBLE',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/aS6PBEiVqAUWAXjBuYP0TjwiFEu.jpg',
            ],
            [
                'id' => 30, 'title' => 'The Fantastic Four: First Steps', 'original_title' => 'The Fantastic Four: First Steps',
                'slug' => 'fantastic-four-first-steps', 'release_date' => '2025-07-25', 'status' => 'coming_soon',
                'duration' => null, 'rating_age' => 'T13', 'score' => null, 'vote_count' => 0,
                'description' => 'Reed Richards, Sue Storm, Johnny Storm và Ben Grimm ra mắt trong vũ trụ MCU — Fantastic Four chính thức gia nhập đại gia đình Marvel.',
                'language' => 'Tiếng Anh', 'country' => 'Mỹ', 'director' => 'Matt Shakman',
                'poster_url'   => 'https://image.tmdb.org/t/p/w500/8KOW2xxJzVTuKJAYJRJCJCJJrKE.jpg',
                'trailer_url'  => 'https://www.youtube.com/watch?v=lCJKEXCGk9s',
                'backdrop_url' => 'https://image.tmdb.org/t/p/original/gsOWOcCBFMM8HbEz9eTAoUHvGVh.jpg',
            ],
        ];

        foreach ($movies as &$m) {
            $m['created_at'] = $now;
            $m['updated_at'] = $now;
        }
        unset($m);

        DB::table('movies')->insert($movies);
        $this->command->line('  → movies done (' . count($movies) . ')');
    }

    // ════════════════════════════════════════════════════════
    private function seedMovieRelations(): void
    {
        // genre_id: 1=Hành động, 2=Kinh dị, 3=Hài hước, 4=Lãng mạn
        //           5=KHVT, 6=Hoạt hình, 7=Tâm lý, 8=Phiêu lưu
        //           9=Tiểu sử, 10=Sử thi
        $movieGenres = [
            [1,5],[1,8],[1,1],
            [2,9],[2,10],[2,7],
            [3,1],[3,3],
            [4,6],[4,3],[4,7],
            [5,2],[5,5],
            [6,5],[6,8],
            [7,1],[7,7],
            [8,5],[8,8],[8,7],
            [9,1],[9,8],[9,5],
            [10,7],[10,2],
            [11,7],[11,9],
            [12,1],[12,8],[12,5],
            [13,1],[13,8],
            [14,4],[14,7],
            [15,1],[15,7],
            [16,3],[16,4],
            [17,1],[17,8],
            [18,5],[18,8],
            [19,9],[19,7],[19,10],
            [20,4],[20,8],[20,7],
            [21,3],[21,8],
            [22,9],[22,4],
            [23,2],[23,7],
            [24,1],[24,3],[24,8],
            [25,8],[25,2],[25,7],
            [26,1],[26,8],[26,5],
            [27,1],[27,8],
            [28,1],[28,8],[28,5],
            [29,8],[29,2],[29,5],
            [30,1],[30,8],[30,5],
        ];

        $rows = array_map(fn($r) => ['movie_id' => $r[0], 'genre_id' => $r[1]], $movieGenres);
        DB::table('movie_genre')->insert($rows);

        // ── movie_actor ──────────────────────────────────────
        DB::table('movie_actor')->insert([
            // Dune 2
            ['movie_id' =>  1, 'actor_id' =>  1, 'role_name' => 'Paul Atreides',        'display_order' => 1],
            ['movie_id' =>  1, 'actor_id' =>  2, 'role_name' => 'Chani',                'display_order' => 2],
            ['movie_id' =>  1, 'actor_id' => 10, 'role_name' => 'Lady Jessica',          'display_order' => 3],
            // Oppenheimer
            ['movie_id' =>  2, 'actor_id' =>  3, 'role_name' => 'J. Robert Oppenheimer','display_order' => 1],
            ['movie_id' =>  2, 'actor_id' =>  4, 'role_name' => 'Katherine Oppenheimer','display_order' => 2],
            // Deadpool & Wolverine
            ['movie_id' =>  3, 'actor_id' =>  5, 'role_name' => 'Deadpool',             'display_order' => 1],
            ['movie_id' =>  3, 'actor_id' =>  6, 'role_name' => 'Wolverine',            'display_order' => 2],
            // Inside Out 2
            ['movie_id' =>  4, 'actor_id' =>  7, 'role_name' => 'Joy',                  'display_order' => 1],
            ['movie_id' =>  4, 'actor_id' =>  8, 'role_name' => 'Anxiety',              'display_order' => 2],
            // Alien: Romulus
            ['movie_id' =>  5, 'actor_id' =>  9, 'role_name' => 'Rain Carradine',       'display_order' => 1],
            // Interstellar
            ['movie_id' =>  6, 'actor_id' => 17, 'role_name' => 'Cooper',               'display_order' => 1],
            ['movie_id' =>  6, 'actor_id' => 16, 'role_name' => 'Brand',                'display_order' => 2],
            // The Dark Knight
            ['movie_id' =>  7, 'actor_id' => 22, 'role_name' => 'Bruce Wayne / Batman', 'display_order' => 1],
            ['movie_id' =>  7, 'actor_id' => 23, 'role_name' => 'The Joker',            'display_order' => 2],
            // Inception
            ['movie_id' =>  8, 'actor_id' => 12, 'role_name' => 'Dom Cobb',             'display_order' => 1],
            // Avengers: Endgame
            ['movie_id' =>  9, 'actor_id' => 14, 'role_name' => 'Tony Stark / Iron Man','display_order' => 1],
            ['movie_id' =>  9, 'actor_id' => 15, 'role_name' => 'Steve Rogers / Cap',   'display_order' => 2],
            // Parasite
            ['movie_id' => 10, 'actor_id' => 12, 'role_name' => 'Ki-woo Kim',           'display_order' => 1],
            // Joker
            ['movie_id' => 11, 'actor_id' => 22, 'role_name' => 'Arthur Fleck / Joker', 'display_order' => 1],
            // Spider-Man: No Way Home
            ['movie_id' => 12, 'actor_id' => 13, 'role_name' => 'Peter Parker',         'display_order' => 1],
            // Top Gun: Maverick
            ['movie_id' => 13, 'actor_id' => 11, 'role_name' => 'Pete "Maverick" Mitchell','display_order' => 1],
            // La La Land
            ['movie_id' => 14, 'actor_id' => 20, 'role_name' => 'Mia Dolan',            'display_order' => 1],
            ['movie_id' => 14, 'actor_id' => 19, 'role_name' => 'Sebastian Wilder',     'display_order' => 2],
            // The Batman
            ['movie_id' => 15, 'actor_id' => 25, 'role_name' => 'Bruce Wayne / Batman', 'display_order' => 1],
            // Barbie
            ['movie_id' => 16, 'actor_id' => 18, 'role_name' => 'Barbie',               'display_order' => 1],
            ['movie_id' => 16, 'actor_id' => 19, 'role_name' => 'Ken',                  'display_order' => 2],
            // John Wick: Chapter 4
            ['movie_id' => 17, 'actor_id' => 21, 'role_name' => 'John Wick',            'display_order' => 1],
            // Avatar: The Way of Water
            ['movie_id' => 18, 'actor_id' => 13, 'role_name' => 'Neytiri',              'display_order' => 1],
            // Killers of the Flower Moon
            ['movie_id' => 19, 'actor_id' => 12, 'role_name' => 'Ernest Burkhart',      'display_order' => 1],
            // Poor Things
            ['movie_id' => 20, 'actor_id' => 20, 'role_name' => 'Bella Baxter',         'display_order' => 1],
            // Wonka
            ['movie_id' => 21, 'actor_id' =>  1, 'role_name' => 'Willy Wonka',          'display_order' => 1],
            // Elvis
            ['movie_id' => 22, 'actor_id' => 24, 'role_name' => 'Elvis Presley',        'display_order' => 1],
            // The Menu
            ['movie_id' => 23, 'actor_id' => 16, 'role_name' => 'Margot',               'display_order' => 1],
            // Guardians Vol. 3
            ['movie_id' => 24, 'actor_id' => 11, 'role_name' => 'Drax',                 'display_order' => 1],
            // The Last of Us
            ['movie_id' => 25, 'actor_id' => 25, 'role_name' => 'Joel Miller',          'display_order' => 1],
            // Coming soon — không cần actor chi tiết, bỏ qua
        ]);

        $this->command->line('  → movie relations done');
    }

    // ════════════════════════════════════════════════════════
    private function seedRoomsAndSeats(): void
    {
        DB::table('screening_rooms')->insert([
            ['id' => 1, 'branch_id' => 1, 'name' => 'Phòng 1', 'room_type' => '2D',  'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'branch_id' => 1, 'name' => 'IMAX',    'room_type' => 'IMAX','created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'branch_id' => 2, 'name' => 'Phòng 1', 'room_type' => '3D',  'created_at' => now(), 'updated_at' => now()],
        ]);

        $allSeats = [];
        foreach ([1, 2, 3] as $roomId) {
            $allSeats = array_merge($allSeats, $this->buildSeatLayout($roomId));
        }

        $this->command->line('  → screening_rooms done (' . count($allSeats) . ' seats)');
    }

    /**
     * Layout: Hàng A-E = 12 cột (cột 5 là lối đi), Hàng F = 8 ghế đôi Sweetbox
     */
    private function buildSeatLayout(int $roomId): array
    {
        $tierByRow = ['A' => 1, 'B' => 1, 'C' => 2, 'D' => 2, 'E' => 3, 'F' => 4];
        $seats     = [];

        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $row) {
            $isDouble = ($row === 'F');
            $cols     = $isDouble ? 8 : 12;

            for ($col = 1; $col <= $cols; $col++) {
                if ($col === 5 && !$isDouble) {
                    $seats[] = ['room_id' => $roomId, 'seat_type_id' => 1, 'seat_tier_id' => 1, 'row_label' => $row, 'col_number' => $col];
                    continue;
                }
                $seats[] = [
                    'room_id'      => $roomId,
                    'seat_type_id' => $isDouble ? 3 : 2,
                    'seat_tier_id' => $tierByRow[$row],
                    'row_label'    => $row,
                    'col_number'   => $col,
                ];
            }
        }
        return $seats;
    }

}