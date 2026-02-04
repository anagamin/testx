<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Requests\ProductIndexRequest;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request): AnonymousResourceCollection
    {
        $filter = $request->filter();

        $products = Product::query()
            ->tap(fn ($q) => $filter->apply($q))
            ->paginate(15);

        return ProductResource::collection($products);
    }
}
