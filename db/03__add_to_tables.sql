--Fehende spalten in Produktetabelle hinzufügen
ALTER TABLE products
ADD COLUMN image_url TEXT;
ALTER TABLE products
ADD COLUMN stock_quantity INTEGER NOT NULL DEFAULT 0;

--Fehlende spalte in Benutzer Tabelle hinzufügen
ALTER TABLE users ADD COLUMN customer_preference INTEGER REFERENCES categories(id);
ALTER TABLE users ADD COLUMN role TEXT NOT NULL DEFAULT 'customer';

ALTER TABLE users ADD COLUMN phone TEXT;
ALTER TABLE users ADD COLUMN birthdate TEXT;

CREATE TABLE order_addresses (
    order_id INTEGER PRIMARY KEY REFERENCES orders(order_id) ON DELETE CASCADE,

    first_name TEXT NOT NULL,
    last_name  TEXT NOT NULL,
    street     TEXT NOT NULL,
    zip        TEXT NOT NULL,
    city       TEXT NOT NULL,
    country    TEXT NOT NULL DEFAULT 'Deutschland',

    email      TEXT NOT NULL,
    phone      TEXT
);
PRAGMA foreign_keys = OFF;

DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS order_addresses; -- falls du schon eine angelegt hast
DROP TABLE IF EXISTS orders;

PRAGMA foreign_keys = ON;

CREATE TABLE orders (
    order_id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id INTEGER REFERENCES users(user_id), -- NULL erlaubt für Gast
    order_number TEXT NOT NULL UNIQUE,
    order_amount REAL NOT NULL,
    order_status TEXT CHECK (order_status IN ('open','paid','shipped','cancelled','returned')) NOT NULL,
    created_at TEXT DEFAULT (datetime('now'))
);

CREATE TABLE order_addresses (
    order_id INTEGER PRIMARY KEY REFERENCES orders(order_id) ON DELETE CASCADE,
    first_name TEXT NOT NULL,
    last_name  TEXT NOT NULL,
    street     TEXT NOT NULL,
    zip        TEXT NOT NULL,
    city       TEXT NOT NULL,
    country    TEXT NOT NULL DEFAULT 'Deutschland',
    email      TEXT NOT NULL,
    phone      TEXT
);

CREATE TABLE order_items (
    order_item_id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(order_id) ON DELETE CASCADE,
    product_id INTEGER NOT NULL REFERENCES products(id),
    quantity INTEGER NOT NULL,
    price_per_unit REAL NOT NULL
);

CREATE TABLE payments (
    payment_id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(order_id) ON DELETE CASCADE,
    amount REAL NOT NULL,
    method TEXT CHECK (method IN ('paypal','klarna','stripe','card')) NOT NULL,
    status TEXT CHECK (status IN ('pending','success','failed')) NOT NULL,
    created_at TEXT DEFAULT (datetime('now'))
);

PRAGMA foreign_keys = ON;
PRAGMA foreign_keys;

PRAGMA foreign_keys = OFF;

ALTER TABLE payments RENAME TO payments_old;

CREATE TABLE payments (
    payment_id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(order_id),
    amount REAL NOT NULL,
    method TEXT CHECK (method IN ('paypal','klarna','stripe','card')) NOT NULL,
    status TEXT CHECK (status IN ('pending','success','failed')) NOT NULL,
    created_at TEXT DEFAULT (datetime('now'))
);

INSERT INTO payments (payment_id, order_id, amount, method, status, created_at)
SELECT payment_id, order_id, amount, method, status, created_at
FROM payments_old;

DROP TABLE payments_old;

PRAGMA foreign_keys = ON;

SELECT sql
FROM sqlite_master
WHERE type='table' AND name='users';

PRAGMA foreign_keys = OFF;

ALTER TABLE users RENAME TO users_old;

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
    country TEXT,
    created_at TEXT DEFAULT (datetime('now')),
    phone TEXT,
    birthdate TEXT
);

-- Daten kopieren: alle Spalten außer customer_preference
INSERT INTO users (user_id, email, password_hash, role, first_name, last_name, street, zip, city, country, created_at, phone, birthdate)
SELECT user_id, email, password_hash, role, first_name, last_name, street, zip, city, country, created_at, phone, birthdate
FROM users_old;

DROP TABLE users_old;

PRAGMA foreign_keys = ON;

ALTER TABLE users
ADD COLUMN customer_number TEXT;

WITH ranked_customers AS (
    SELECT
        user_id,
        ROW_NUMBER() OVER (ORDER BY user_id) AS rn
    FROM users
    WHERE role = 'customer'
)
UPDATE users
SET customer_number = 'K' || printf('%05d', (
    SELECT rn
    FROM ranked_customers
    WHERE ranked_customers.user_id = users.user_id
))
WHERE role = 'customer';


SELECT name, type, sql
FROM sqlite_master
WHERE sql LIKE '%users_old%';


SELECT sql FROM sqlite_master WHERE type='table' AND name='orders';
SELECT sql FROM sqlite_master WHERE type='table' AND name='order_addresses';
SELECT sql FROM sqlite_master WHERE type='table' AND name='order_items';
SELECT sql FROM sqlite_master WHERE type='table' AND name='payments';
