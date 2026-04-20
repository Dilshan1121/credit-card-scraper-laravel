<?php

namespace App\Http\Controllers;

use App\Services\OfferRepository;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function search(Request $request, OfferRepository $repo)
    {
        $query = trim((string) $request->query('q', ''));
        if ($query === '') {
            return response()->json(['results' => [], 'count' => 0, 'suggestions' => []]);
        }
        $results = $repo->searchByMerchant($query);
        $suggestions = [];
        if (empty($results)) {
            $suggestions = $repo->suggestMerchants($query, 5);
        }
        return response()->json([
            'results'     => $results,
            'count'       => count($results),
            'query'       => $query,
            'suggestions' => $suggestions,
        ]);
    }

    public function stats(OfferRepository $repo)
    {
        return response()->json($repo->getStats());
    }

    public function banks(OfferRepository $repo)
    {
        return response()->json($repo->listBanks());
    }

    public function topOffers(Request $request, OfferRepository $repo)
    {
        $category = $request->query('category');
        $bank     = $request->query('bank');
        $limit    = (int) $request->query('limit', 12);
        return response()->json($repo->topOffers($limit, $category, $bank));
    }
}
