<?php

namespace App\Http\Controllers;

use App\Services\OfferRepository;

class HomeController extends Controller
{
    public function index(OfferRepository $repo)
    {
        return view('index', [
            'stats'       => $repo->getStats(),
            'banks'       => $repo->listBanks(),
            'top_offers'  => $repo->topOffers(12),
            'mega_offers' => $repo->topOffers(20),
            'categories'  => $repo->listCategories(),
        ]);
    }
}
