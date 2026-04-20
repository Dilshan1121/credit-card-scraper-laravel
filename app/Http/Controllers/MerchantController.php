<?php

namespace App\Http\Controllers;

use App\Services\OfferRepository;
use Illuminate\Http\Request;

class MerchantController extends Controller
{
    public function index(Request $request, OfferRepository $repo)
    {
        $category = $request->query('category');
        $bank     = $request->query('bank');
        $sort     = $request->query('sort', 'popular');
        $search   = trim((string) $request->query('q', '')) ?: null;

        $merchants = $repo->listMerchantsWithCounts(
            category: $category,
            search:   $search,
            bankSlug: $bank,
            sort:     $sort,
        );

        return view('merchants', [
            'merchants'       => $merchants,
            'categories'      => $repo->listCategories(),
            'banks'           => $repo->listBanks(),
            'stats'           => $repo->getStats(),
            'active_category' => $category ?: 'all',
            'active_bank'     => $bank ?: 'all',
            'active_sort'     => $sort,
            'active_search'   => $search ?? '',
        ]);
    }
}
