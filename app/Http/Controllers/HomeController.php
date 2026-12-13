<?php

namespace App\Http\Controllers;

use App\Services\HomeService;

class HomeController extends Controller
{
    public function __construct(
        private readonly HomeService $homeService
    ) {
    }

    public function index()
    {
        return view('home', $this->homeService->getHomeData());

    }
}
