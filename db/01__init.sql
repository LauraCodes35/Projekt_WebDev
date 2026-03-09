--Kategorien Tabelle erstellen
CREATE TABLE categories (
    category_id     INTEGER PRIMARY KEY AUTOINCREMENT,
    parent_id       INTEGER REFERENCES categories(category_id),
    name            TEXT NOT NULL,
    category_number TEXT NOT NULL UNIQUE,
    category_status TEXT CHECK (category_status IN ('active','inactive')) NOT NULL,
    created_at      TEXT DEFAULT (datetime('now')),
    updated_at      TEXT
);

--Produkte Tabelle erstellen
CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL REFERENCES categories(category_id),
    product_number TEXT UNIQUE,
    name TEXT NOT NULL,
    price REAL NOT NULL,
    description TEXT,
    status TEXT CHECK (status IN ('active','inactive')) NOT NULL,
    special_status TEXT,
    created_at TEXT DEFAULT (datetime('now')),
    updated_at TEXT,
);

--Zahlungen Tabelle erstellen
CREATE TABLE payments (
    payment_id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(order_id),
    amount REAL NOT NULL,
    method TEXT CHECK (method IN ('paypal','creditcard','invoice','prepayment')) NOT NULL,
    status TEXT CHECK (status IN ('pending','success','failed')) NOT NULL,
    created_at TEXT DEFAULT (datetime('now'))
);

--Bestellungen Tabelle erstellen
CREATE TABLE orders (
    order_id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id INTEGER NOT NULL REFERENCES users(user_id),
    order_number TEXT NOT NULL UNIQUE,
    order_amount REAL NOT NULL,
    order_status TEXT CHECK (order_status IN ('open','paid','shipped','cancelled','returned')) NOT NULL,
    
    -- Versandinformationen
    shipping_first_name TEXT NOT NULL,
    shipping_last_name TEXT NOT NULL,
    shipping_street TEXT NOT NULL,
    shipping_zip TEXT NOT NULL,
    shipping_city TEXT NOT NULL,

    created_at TEXT DEFAULT (datetime('now'))
);
--Bestellpositionen Tabelle erstellen
CREATE TABLE order_items (
    order_item_id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(order_id),
    product_id INTEGER NOT NULL REFERENCES products(id),
    quantity INTEGER NOT NULL,
    price_per_unit REAL NOT NULL
);
--Benutzer Tabelle erstellen
CREATE TABLE users (
    user_id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    role TEXT CHECK (role IN ('customer','admin')) NOT NULL,
    first_name TEXT,
    last_name TEXT,
    street TEXT,
    zip TEXT,
    city TEXT,
    created_at TEXT DEFAULT (datetime('now'))
);
--Performancerelevante Indizes erstellen:
CREATE INDEX idx_products_category_id ON products(category_id);
CREATE INDEX idx_orders_customer_id ON orders(customer_id);
CREATE INDEX idx_categories_parent_id ON categories(parent_id);
CREATE INDEX idx_order_items_order_id ON order_items(order_id);

