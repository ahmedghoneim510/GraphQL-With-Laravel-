<?php

namespace App\GraphQL\Queries;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class ProductQuery
{
    public function __invoke(): Collection
    {
        return Product::query()
            ->with('category')
            ->latest('id')
            ->get();
    }
}
