<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

readonly class ProductFilter
{
    public function __construct(
        public ?string $q = null,
        public ?float $priceFrom = null,
        public ?float $priceTo = null,
        public ?int $categoryId = null,
        public ?bool $inStock = null,
        public ?float $ratingFrom = null,
        public ?string $sort = null,
    ) {}

    public function apply(Builder $query): Builder
    {
        $query
            ->when($this->q, fn ($q) =>
                $q->where('name', 'like', '%' . $this->escapeLike($this->q) . '%')
            )
            ->when($this->priceFrom, fn ($q) =>
                $q->where('price', '>=', $this->priceFrom)
            )
            ->when($this->priceTo, fn ($q) =>
                $q->where('price', '<=', $this->priceTo)
            )
            ->when($this->categoryId, fn ($q) =>
                $q->where('category_id', $this->categoryId)
            )
            ->when(!is_null($this->inStock), fn ($q) =>
                $q->where('in_stock', $this->inStock)
            )
            ->when($this->ratingFrom, fn ($q) =>
                $q->where('rating', '>=', $this->ratingFrom)
            );

        return $this->applySort($query);
    }

    /**
     * Экранирует символы % и _ для буквального поиска в LIKE.
     */
    protected function escapeLike(string $value): string
    {
        return str_replace(
            ['\\', '%', '_'],
            ['\\\\', '\\%', '\\_'],
            $value
        );
    }

    protected function applySort(Builder $query): Builder
    {
        return match ($this->sort) {
            'price_asc'   => $query->orderBy('price'),
            'price_desc'  => $query->orderByDesc('price'),
            'rating_desc' => $query->orderByDesc('rating'),
            'newest'      => $query->orderByDesc('created_at'),
            default       => $query->orderBy('id'),
        };
    }
}
