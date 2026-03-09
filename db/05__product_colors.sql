CREATE TABLE product_colors (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INT NOT NULL REFERENCES products(id),
    color_name TEXT NOT NULL,
    color_hex TEXT NOT NULL
);

ALTER TABLE product_colors
ADD COLUMN image_url TEXT;
--Daten einfügen
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(8, 'Weiß', '#FFFFFF', "assets/img/top_melinda_white.jpg"),
(8, 'Schwarz', '#000000', "assets/img/top_melinda_black.jpg"),
(8, 'Rot', '#FF0000', "assets/img/top_melinda_red.jpg"),
(8, 'Blau', '#0000FF', "assets/img/top_melinda_blue.jpg");

DELETE FROM product_colors WHERE id=5;
DELETE FROM product_colors WHERE id=6;
DELETE FROM product_colors WHERE id=7;
DELETE FROM product_colors WHERE id=8;
