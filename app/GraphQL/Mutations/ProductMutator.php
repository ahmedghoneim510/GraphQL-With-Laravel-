<?php

namespace App\GraphQL\Mutations;

use App\Models\Product;
use App\Services\ProductService;

class ProductMutator
{
    public function __construct(private ProductService $productService) {}

    /**
     * @param  array<string, mixed>  $args
     */
    public function createProduct($_, array $args): Product
    {
        return $this->productService->create($args);
    }
}
