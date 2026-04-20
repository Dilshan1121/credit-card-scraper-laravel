<?php

namespace App\Http\Controllers;

use App\Services\OfferRepository;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function index(Request $request, OfferRepository $repo)
    {
        $cards = $repo->listCards();
        $banks = $repo->listBanks();
        $stats = $repo->getStats();

        // Decode JSON features for each card
        foreach ($cards as &$card) {
            $card->features = json_decode($card->features, true) ?: [];
        }

        // Pre-selected card IDs from query string (?cards=1,5,12)
        $selectedIds = [];
        if ($request->has('cards')) {
            $selectedIds = array_map('intval', explode(',', $request->query('cards')));
        }

        return view('compare', [
            'cards' => $cards,
            'banks' => $banks,
            'stats' => $stats,
            'selectedIds' => $selectedIds,
        ]);
    }
}
