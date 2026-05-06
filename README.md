# Laravel GraphQL E-commerce API

Production-style e-commerce backend built with Laravel and Lighthouse GraphQL.

## Stack

- Laravel 13
- Lighthouse GraphQL (`nuwave/lighthouse`)
- Laravel Sanctum (`laravel/sanctum`)
- MySQL

## Features

- Authentication
  - Register
  - Login
  - `me` query
- Catalog
  - Categories
  - Products
- Cart
  - Add to cart
  - Update quantity
  - Remove item
  - View cart
- Orders
  - Checkout from cart
  - Creates `orders` and `order_items`
  - Reduces stock
  - Clears cart

## Architecture

- Service layer for business logic:
  - `App\Services\ProductService`
  - `App\Services\CartService`
  - `App\Services\CheckoutService`
- Thin GraphQL resolvers in:
  - `app/GraphQL/Queries`
  - `app/GraphQL/Mutations`
- Checkout is transaction-safe.
- Eager loading is used to avoid N+1 where needed.

## Project Structure

```text
app/
├── GraphQL/
│   ├── Mutations/
│   └── Queries/
├── Models/
└── Services/
graphql/
├── schema.graphql
└── postman-schema.graphql
```

## Setup

1. Install dependencies:

```bash
composer install
```

2. Configure environment:

- Update `.env` with your MySQL credentials.
- Ensure:
  - `DB_CONNECTION=mysql`
  - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

3. Generate key and migrate:

```bash
php artisan key:generate
php artisan migrate:fresh --seed --no-interaction
```

4. Start server:

```bash
php artisan serve --host=127.0.0.1 --port=8001
```

GraphQL endpoint:

- `http://127.0.0.1:8001/graphql`

## GraphQL Notes

- Main runtime schema: `graphql/schema.graphql` (Lighthouse directives included)
- Postman import schema: `graphql/postman-schema.graphql` (plain SDL, no Lighthouse directives)

## Example Operations

Register:

```graphql
mutation {
  register(name: "Test User", email: "test2@example.com", password: "password123") {
    token
    user { id name email }
  }
}
```

Products:

```graphql
query {
  products {
    id
    name
    price
    stock
    category { id name }
  }
}
```

Checkout:

```graphql
mutation {
  checkout {
    id
    total
    orderItems {
      qty
      price
      product { id name }
    }
  }
}
```

## Common Troubleshooting

- If GraphQL cache-related errors appear:

```bash
php artisan lighthouse:clear-query-cache
php artisan lighthouse:clear-cache
php artisan optimize:clear
```

- If Postman cannot import directives like `@field`:
  - import `graphql/postman-schema.graphql` instead.
