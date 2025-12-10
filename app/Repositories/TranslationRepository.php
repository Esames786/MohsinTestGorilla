<?php

namespace App\Repositories;

use App\Models\TranslationKey;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TranslationRepository
{
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = TranslationKey::query()->with(['values', 'tags']);

        if (! empty($filters['locale'])) {
            $query->forLocale($filters['locale']);
        }

        if (! empty($filters['tag'])) {
            $query->withTagSlug($filters['tag']);
        }

        if (! empty($filters['key'])) {
            $query->where('key', 'like', '%' . $filters['key'] . '%');
        }

        if (! empty($filters['q'])) {
            $query->searchKeyOrValue($filters['q']);
        }

        return $query->orderBy('id')->paginate($perPage);
    }

    public function findWithRelations(int $id): ?TranslationKey
    {
        return TranslationKey::query()
            ->with(['values', 'tags'])
            ->find($id);
    }
}
