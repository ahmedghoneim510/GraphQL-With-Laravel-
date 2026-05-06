<?php

namespace App\GraphQL\Queries;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryQuery
{
    public function __invoke(): Collection
    {
        return Category::query()
            ->with('products')
            ->orderBy('name')
            ->get();
    }
}
