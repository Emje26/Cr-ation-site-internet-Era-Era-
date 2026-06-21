-- Schéma SQLite (développement local uniquement).
-- En production, utilisez database/schema.sql (MySQL, compatible WooCommerce).

CREATE TABLE IF NOT EXISTS ee_categories (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    name        TEXT NOT NULL,
    slug        TEXT NOT NULL UNIQUE,
    description TEXT,
    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS ee_products (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id    INTEGER,
    sku            TEXT,
    name           TEXT NOT NULL,
    slug           TEXT NOT NULL UNIQUE,
    description    TEXT,
    price          REAL NOT NULL DEFAULT 0,
    sale_price     REAL,
    stock_quantity INTEGER NOT NULL DEFAULT 0,
    image          TEXT,
    is_featured    INTEGER NOT NULL DEFAULT 0,
    status         TEXT NOT NULL DEFAULT 'publish',
    created_at     TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES ee_categories (id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS ee_orders (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    reference      TEXT NOT NULL UNIQUE,
    customer_name  TEXT NOT NULL,
    customer_email TEXT NOT NULL,
    total          REAL NOT NULL DEFAULT 0,
    status         TEXT NOT NULL DEFAULT 'pending',
    created_at     TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS ee_order_items (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id   INTEGER NOT NULL,
    product_id INTEGER,
    name       TEXT NOT NULL,
    unit_price REAL NOT NULL,
    quantity   INTEGER NOT NULL DEFAULT 1,
    FOREIGN KEY (order_id) REFERENCES ee_orders (id) ON DELETE CASCADE
);
