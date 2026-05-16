<?php

namespace App\Http\Controllers;

use App\Repositories\MovieRepository;

class HomeController extends Controller
{
    public function __construct(
        private readonly MovieRepository $movieRepo,
    ) {}

    public function index()
    {
        // Tất cả từ DB thật — không có mock
        $nowShowing = $this->movieRepo->getNowShowing(8);
        $comingSoon = $this->movieRepo->getComingSoon(4);

        // Hero slider: 5 phim đang chiếu đầu tiên
        $slides = $this->movieRepo->getNowShowing(5);

        return view('home', compact('nowShowing', 'comingSoon', 'slides'));
    }
}