# Online Bookstore — Entity-Relationship Diagram (ERD)

Author: Dam Trung Kien (`24070558`)  
Course: INS3064 — Week 06 Homework 06

## 1. Crow's Foot Text Diagram

```text
+------------------+          +----------------------+          +------------------+
|    publishers    |          |        books         |          |     authors      |
+------------------+          +----------------------+          +------------------+
| PK id            |1       * | PK id                |          | PK id            |
|    name (UQ)     |----------+ FK publisher_id      |          |    full_name     |
|    address       |          |    title             |          |    nationality   |
|    website       |          |    isbn (UQ)         |          |    biography     |
|    created_at    |          |    price             |          |    created_at    |
+------------------+          |    stock             |          +------------------+
                              |    publication_date  |                   |
                              |    description       |                   | 1
                              +----------+-----------+                   |
                                 |       |       |                       *
                     +-----------+       |       +-----------+  +------------------+
                     | 1                 | 1                 |  |   book_authors   |
                     |                   |                   |  +------------------+
                     *                   *                   *  | PK,FK book_id    |
           +------------------+ +-----------------+  +----------+ PK,FK author_id  |
           | book_categories  | |   order_items   |  |  reviews |------------------+
           +------------------+ +-----------------+  +----------+
           | PK,FK book_id    | | PK id           |  | PK id    |
           | PK,FK category_id| | FK order_id     |  | FK book_id
           +--------+---------+ | FK book_id      |  | FK customer_id
                    | *         |    quantity     |  |    rating (1..5)
                    |           |    unit_price   |  |    comment
                    | 1         |    subtotal     |  |    created_at
           +--------+---------+ +--------+--------+  +----+-----+
           |    categories    |          | *              | *
           +------------------+          |                |
           | PK id            |<--+      | 1              |
           |    name (UQ)     |   | *  +-+-----------+    |
           |    description   |   |    |    orders   |    |
           | FK parent_id     +---+    +-------------+    |
           +------------------+        | PK id       |    |
             (self-referencing 1:N)    | FK customer_id   |
                                       |    order_date    |
                                       |    status        |
                                       |    total_amount  |
                                       |    shipping_addr |
                                       +------+-----------+
                                              | *
                                              | 1
                                       +------+-----------+
                                       |    customers     |
                                       +------------------+
                                       | PK id            |
                                       |    full_name     |
                                       |    email (UQ)    |
                                       |    password_hash |
                                       |    address       |
                                       |    phone         |
                                       |    created_at    |
                                       +------------------+
```

## 2. Relationship Cardinalities

| Relationship | Cardinality | Implementation |
|---|---|---|
| `publishers` → `books` | 1 : N | `books.publisher_id` FK (`ON DELETE RESTRICT`) |
| `books` ↔ `authors` | M : N | Junction table `book_authors (book_id, author_id)` |
| `books` ↔ `categories` | M : N | Junction table `book_categories (book_id, category_id)` |
| `categories` → `categories` | 1 : N (optional) | Self-referencing `categories.parent_id` (`ON DELETE SET NULL`) |
| `customers` → `orders` | 1 : N | `orders.customer_id` FK (`ON DELETE RESTRICT`) |
| `orders` → `order_items` | 1 : N | `order_items.order_id` FK (`ON DELETE CASCADE`) |
| `books` → `order_items` | 1 : N | `order_items.book_id` FK (`ON DELETE RESTRICT`) |
| `customers` → `reviews` | 1 : N | `reviews.customer_id` FK (`ON DELETE CASCADE`) |
| `books` → `reviews` | 1 : N | `reviews.book_id` FK (`ON DELETE CASCADE`) |

## 3. Entity & Attribute Details

| Table | Key Attributes |
|---|---|
| `publishers` | `id` (PK), `name` (UNIQUE), `address`, `website`, `created_at` |
| `authors` | `id` (PK), `full_name`, `nationality`, `biography`, `created_at` |
| `categories` | `id` (PK), `name` (UNIQUE), `description`, `parent_id` (FK nullable → `categories.id`) |
| `books` | `id` (PK), `publisher_id` (FK), `title`, `isbn` (UNIQUE), `price`, `stock`, `publication_date`, `description`, `created_at` |
| `book_authors` | `book_id` (PK, FK), `author_id` (PK, FK) |
| `book_categories` | `book_id` (PK, FK), `category_id` (PK, FK) |
| `customers` | `id` (PK), `full_name`, `email` (UNIQUE), `password_hash`, `phone`, `address`, `created_at` |
| `orders` | `id` (PK), `customer_id` (FK), `order_date`, `status` (ENUM), `total_amount`, `shipping_address`, `created_at` |
| `order_items` | `id` (PK), `order_id` (FK), `book_id` (FK), `quantity`, `unit_price`, `subtotal` |
| `reviews` | `id` (PK), `book_id` (FK), `customer_id` (FK), `rating` (CHECK 1–5), `comment`, `created_at`, `UNIQUE(book_id, customer_id)` |

## 4. Third Normal Form (3NF) Justification

- **1NF (Atomic values, no repeating groups):** Each column holds a single scalar value. Multi-valued attributes like multiple authors or genres are never stored as comma-separated strings; they are split into `book_authors` and `book_categories`.
- **2NF (No partial dependencies):** Every non-key attribute in tables with composite primary keys (`book_authors`, `book_categories`) is absent or depends on the full composite key. Single-column surrogate primary keys (`id`) guarantee no partial dependencies in the remaining tables.
- **3NF (No transitive dependencies):** Publisher details (`address`, `website`) live exclusively in `publishers`, not inside `books`. Customer details (`full_name`, `email`) live exclusively in `customers`, not inside `orders` or `reviews`. Updating a publisher website or customer address happens in exactly one row. Note that `order_items.unit_price` is an intentional historical price snapshot representing the price paid at purchase time, not a redundant dependency on `books.price`.
