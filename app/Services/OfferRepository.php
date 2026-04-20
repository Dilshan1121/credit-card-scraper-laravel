<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Read-only repository that mirrors the Python Repository
 * at ../credit-card-scraper/database/repository.py.
 *
 * All writes are owned by the Python scraper. This class only reads.
 */
class OfferRepository
{
    /** Lowercase, strip common suffixes, collapse whitespace. */
    private function normalizeMerchant(string $name): string
    {
        $n = strtolower(trim($name));
        $n = preg_replace('/\b(the|plc|pvt|ltd|private|limited|lanka)\b/', '', $n);
        return trim(preg_replace('/\s+/', ' ', $n));
    }

    public function getStats(): array
    {
        return [
            'banks'     => (int) DB::selectOne('SELECT COUNT(*) AS n FROM banks')->n,
            'cards'     => (int) DB::selectOne('SELECT COUNT(*) AS n FROM cards')->n,
            'merchants' => (int) DB::selectOne('SELECT COUNT(*) AS n FROM merchants')->n,
            'offers'    => (int) DB::selectOne('SELECT COUNT(*) AS n FROM offers WHERE is_active = TRUE')->n,
        ];
    }

    public function listBanks(): array
    {
        return DB::select(
            'SELECT b.id, b.slug, b.name, b.website,
                    (SELECT COUNT(*) FROM cards c WHERE c.bank_id = b.id) AS card_count,
                    (SELECT COUNT(*) FROM offers o
                     WHERE o.bank_id = b.id AND o.is_active = TRUE) AS offer_count
             FROM banks b
             ORDER BY b.name'
        );
    }

    public function topOffers(int $limit = 12, ?string $category = null, ?string $bankSlug = null): array
    {
        $where = ['o.is_active = TRUE', 'o.discount_percent IS NOT NULL'];
        $params = [];
        if ($category) {
            $where[] = 'm.category = ?';
            $params[] = $category;
        }
        if ($bankSlug) {
            $where[] = 'b.slug = ?';
            $params[] = $bankSlug;
        }
        $params[] = $limit;

        $sql = 'SELECT b.name AS bank_name, b.slug AS bank_slug,
                       m.name AS merchant, m.category,
                       o.discount_percent, o.discount_description,
                       o.valid_until, o.source_url
                FROM offers o
                JOIN banks b ON o.bank_id = b.id
                JOIN merchants m ON o.merchant_id = m.id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY CAST(REPLACE(o.discount_percent, "%", "") AS UNSIGNED) DESC
                LIMIT ?';

        return DB::select($sql, $params);
    }

    public function listMerchantsWithCounts(
        ?string $category = null,
        ?string $search = null,
        ?string $bankSlug = null,
        string $sort = 'popular'
    ): array {
        $where = ['o.is_active = TRUE'];
        $params = [];
        if ($category && $category !== 'all') {
            $where[] = 'm.category = ?';
            $params[] = $category;
        }
        if ($bankSlug && $bankSlug !== 'all') {
            $where[] = 'm.id IN (SELECT o2.merchant_id FROM offers o2
                                 JOIN banks b2 ON b2.id = o2.bank_id
                                 WHERE b2.slug = ? AND o2.is_active = TRUE)';
            $params[] = $bankSlug;
        }
        if ($search) {
            $where[] = 'm.normalized_name LIKE ?';
            $params[] = '%' . $this->normalizeMerchant($search) . '%';
        }

        $sortClauses = [
            'popular'  => 'offer_count DESC, m.name ASC',
            'discount' => 'max_discount DESC, offer_count DESC',
            'name'     => 'm.name ASC',
            'banks'    => 'bank_count DESC, offer_count DESC',
        ];
        $orderBy = $sortClauses[$sort] ?? $sortClauses['popular'];

        $sql = 'SELECT m.id, m.name, m.category,
                       COUNT(DISTINCT o.id) AS offer_count,
                       COUNT(DISTINCT o.bank_id) AS bank_count,
                       MAX(CAST(REPLACE(o.discount_percent, "%", "") AS UNSIGNED)) AS max_discount
                FROM merchants m
                JOIN offers o ON o.merchant_id = m.id
                WHERE ' . implode(' AND ', $where) . '
                GROUP BY m.id, m.name, m.category
                ORDER BY ' . $orderBy;

        return DB::select($sql, $params);
    }

    public function listCategories(): array
    {
        return DB::select(
            'SELECT m.category, COUNT(o.id) AS offer_count
             FROM merchants m
             JOIN offers o ON o.merchant_id = m.id
             WHERE m.category IS NOT NULL AND o.is_active = TRUE
             GROUP BY m.category
             ORDER BY offer_count DESC'
        );
    }

    public function searchByMerchant(string $query): array
    {
        $normalized = $this->normalizeMerchant($query);
        return DB::select(
            'SELECT b.name AS bank_name,
                    m.name AS merchant, o.discount_percent,
                    o.discount_description, o.valid_from, o.valid_until,
                    o.conditions,
                    GROUP_CONCAT(DISTINCT c.card_name SEPARATOR ", ") AS card_names
             FROM offers o
             JOIN banks b ON o.bank_id = b.id
             JOIN merchants m ON o.merchant_id = m.id
             LEFT JOIN card_offers co ON co.offer_id = o.id
             LEFT JOIN cards c ON co.card_id = c.id
             WHERE m.normalized_name LIKE ?
               AND o.is_active = TRUE
             GROUP BY o.id, b.name, m.name, o.discount_percent,
                      o.discount_description, o.valid_from, o.valid_until,
                      o.conditions
             ORDER BY CAST(REPLACE(o.discount_percent, "%", "") AS UNSIGNED) DESC',
            ['%' . $normalized . '%']
        );
    }

    /**
     * Return up to $limit merchant name suggestions for a (possibly
     * misspelled) query. Uses SOUNDEX + first-3-char prefix.
     */
    public function suggestMerchants(string $query, int $limit = 5): array
    {
        $normalized = $this->normalizeMerchant($query);
        if ($normalized === '') {
            return [];
        }
        $prefix = substr($normalized, 0, 3);
        $rows = DB::select(
            'SELECT m.name,
                    (SOUNDEX(m.name) = SOUNDEX(?)) AS soundex_match,
                    (m.normalized_name LIKE ?)     AS prefix_match,
                    COUNT(o.id)                    AS offer_count
             FROM merchants m
             JOIN offers o ON o.merchant_id = m.id
             WHERE o.is_active = TRUE
               AND (
                   SOUNDEX(m.name) = SOUNDEX(?)
                   OR m.normalized_name LIKE ?
               )
             GROUP BY m.id, m.name, m.normalized_name
             ORDER BY soundex_match DESC,
                      prefix_match DESC,
                      offer_count DESC
             LIMIT ?',
            [$normalized, $prefix . '%', $normalized, $prefix . '%', $limit]
        );
        return array_map(fn($r) => $r->name, $rows);
    }

    public function listCards(?string $bankSlug = null): array
    {
        $where = ['1=1'];
        $params = [];
        if ($bankSlug) {
            $where[] = 'b.slug = ?';
            $params[] = $bankSlug;
        }

        return DB::select(
            'SELECT c.id, c.card_name, c.tier, c.card_type, c.annual_fee,
                    c.joining_fee, c.interest_rate, c.features, c.image_url,
                    b.name AS bank_name, b.slug AS bank_slug,
                    (SELECT COUNT(*) FROM card_offers co
                     JOIN offers o ON o.id = co.offer_id
                     WHERE co.card_id = c.id AND o.is_active = TRUE) AS offer_count
             FROM cards c
             JOIN banks b ON c.bank_id = b.id
             WHERE ' . implode(' AND ', $where) . '
             ORDER BY b.name, c.card_name',
            $params
        );
    }
}
