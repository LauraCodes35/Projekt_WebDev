SELECT name FROM sqlite_master WHERE type='table' AND name IN ('users','users_old','orders');

ALTER TABLE orders RENAME TO orders_bak_fixfk;

SELECT name FROM sqlite_master WHERE type='table' AND name IN ('orders','orders_bak_fixfk');

CREATE TABLE orders (
    order_id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id INTEGER REFERENCES users(user_id), -- NULL erlaubt für Gast
    order_number TEXT NOT NULL UNIQUE,
    order_amount REAL NOT NULL,
    order_status TEXT CHECK (order_status IN ('open','paid','shipped','cancelled','returned')) NOT NULL,
    created_at TEXT DEFAULT (datetime('now'))
);

INSERT INTO orders (order_id, customer_id, order_number, order_amount, order_status, created_at)
SELECT order_id, customer_id, order_number, order_amount, order_status, created_at
FROM orders_bak_fixfk;

DROP TABLE orders_bak_fixfk;
SELECT sql FROM sqlite_master WHERE type='table' AND name='orders';

SELECT name, type, tbl_name, sql
FROM sqlite_master
WHERE sql LIKE '%orders_bak_fixfk%';

SELECT sql FROM sqlite_master WHERE type='table' AND name='orders';

PRAGMA foreign_keys=OFF;
BEGIN;

ALTER TABLE order_addresses RENAME TO order_addresses_old;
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

INSERT INTO order_addresses (order_id, first_name, last_name, street, zip, city, country, email, phone)
SELECT order_id, first_name, last_name, street, zip, city, country, email, phone
FROM order_addresses_old;

DROP TABLE order_addresses_old;
COMMIT;
PRAGMA foreign_keys=ON;

PRAGMA foreign_keys=OFF;
BEGIN;

ALTER TABLE order_items RENAME TO order_items_old;

CREATE TABLE order_items (
    order_item_id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES orders(order_id) ON DELETE CASCADE,
    product_id INTEGER NOT NULL REFERENCES products(id),
    quantity INTEGER NOT NULL,
    price_per_unit REAL NOT NULL
);

INSERT INTO order_items (order_item_id, order_id, product_id, quantity, price_per_unit)
SELECT order_item_id, order_id, product_id, quantity, price_per_unit
FROM order_items_old;

DROP TABLE order_items_old;

COMMIT;
PRAGMA foreign_keys=ON;

PRAGMA foreign_keys=OFF;
BEGIN;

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

COMMIT;
PRAGMA foreign_keys=ON;

PRAGMA foreign_key_list(order_addresses);
PRAGMA foreign_key_list(order_items);
PRAGMA foreign_key_list(payments);
PRAGMA foreign_key_list(orders);

SELECT 
    m.name   AS table_name,
    fk."from" AS column_name,
    fk."table" AS references_table,
    fk."to"   AS references_column,
    fk.on_delete
FROM sqlite_master m
JOIN pragma_foreign_key_list(m.name) fk
WHERE m.type = 'table'
ORDER BY m.name;

