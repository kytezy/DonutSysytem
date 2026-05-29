# Donut Delight ERD

## Logical ERD

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ ADDRESSES : saves
    CATEGORIES ||--o{ PRODUCTS : groups
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ ORDER_ITEMS : appears_in

    USERS {
        bigint id
        string name
        string email
        string role
    }

    CATEGORIES {
        bigint id
        string name
    }

    PRODUCTS {
        bigint id
        bigint category_id
        string name
        decimal price
    }

    ORDERS {
        bigint id
        bigint user_id
        decimal total
        string status
    }

    ORDER_ITEMS {
        bigint id
        bigint order_id
        bigint product_id
        integer quantity
        decimal price
    }

    ADDRESSES {
        bigint id
        bigint user_id
        string address
        string city
        string zip_code
    }
```

## Physical ERD

```mermaid
erDiagram
    users ||--o{ orders : "orders.user_id"
    users ||--o{ addresses : "addresses.user_id"
    categories ||--o{ products : "products.category_id"
    orders ||--|{ order_items : "order_items.order_id"
    products ||--o{ order_items : "order_items.product_id"
```

## Physical Schema

| Table | Columns |
| --- | --- |
| `users` | `id` PK, `name`, `email` unique, `email_verified_at`, `password`, `remember_token`, `is_admin`, `role`, `created_at`, `updated_at` |
| `categories` | `id` PK, `name` unique, `created_at`, `updated_at` |
| `products` | `id` PK, `name`, `description`, `price`, `image`, `category_id` FK nullable, `is_featured`, `created_at`, `updated_at` |
| `orders` | `id` PK, `user_id` FK nullable, `customer_name`, `email`, `phone`, `address`, `city`, `shipping_method`, `payment_method`, `notes`, `total`, `status`, `created_at`, `updated_at` |
| `order_items` | `id` PK, `order_id` FK, `product_id` FK, `quantity`, `price`, `created_at`, `updated_at` |
| `addresses` | `id` PK, `user_id` FK, `address`, `city`, `zip_code`, `created_at`, `updated_at` |
| `personal_access_tokens` | `id` PK, `tokenable_type`, `tokenable_id`, `name`, `token` unique, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at` |

## Key Relationships

- One user can place many orders.
- One user can save many addresses.
- One category can contain many products.
- One order contains one or more order items.
- One product can appear in many order items.
