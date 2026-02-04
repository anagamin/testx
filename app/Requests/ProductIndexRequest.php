<?php

namespace App\Requests;

use App\Filters\ProductFilter;
use Illuminate\Foundation\Http\FormRequest;

class ProductIndexRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'q'            => ['nullable', 'string'],
            'price_from'   => ['nullable', 'numeric'],
            'price_to'     => ['nullable', 'numeric'],
            'category_id'  => ['nullable', 'integer'],
            'in_stock'     => ['nullable', 'boolean'],
            'rating_from'  => ['nullable', 'numeric', 'between:0,5'],
            'sort'         => ['nullable', 'string'],
        ];
    }

    public function filter(): ProductFilter
    {
        $priceFrom = $this->input('price_from');
        $priceTo = $this->input('price_to');
        $categoryId = $this->input('category_id');
        $inStock = $this->input('in_stock');
        $ratingFrom = $this->input('rating_from');

        return new ProductFilter(
            q: $this->input('q'),
            priceFrom: $priceFrom !== null ? (float) $priceFrom : null,
            priceTo: $priceTo !== null ? (float) $priceTo : null,
            categoryId: $categoryId !== null ? (int) $categoryId : null,
            inStock: $inStock !== null ? filter_var($inStock, FILTER_VALIDATE_BOOLEAN) : null,
            ratingFrom: $ratingFrom !== null ? (float) $ratingFrom : null,
            sort: $this->input('sort'),
        );
    }
}
