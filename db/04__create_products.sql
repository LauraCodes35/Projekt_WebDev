--Produkte erstellen
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(1, 'PROD001', 'T-Shirt "Montgomery"', 19.99, 'Bequemes Baumwoll-T-Shirt mit Rundhalsausschnitt.', 'active', 100, 'new arrival', "assets/img/t-shirt.jpg"),
(1, 'PROD002', 'Jeans "Classic Fit"', 49.99, 'Zeitlose Jeans mit geradem Schnitt und mittlerer Leibhöhe.', 'active', 50, 'bestseller', "assets/img/jeans.jpg"),
(2, 'PROD003', 'Ledergürtel "Premium"', 29.99, 'Hochwertiger Ledergürtel mit eleganter Schnalle.', 'active', 75, 'almost sold out', "assets/img/ledergurtel.jpg"),
(3, 'PROD004', 'Sneaker "Urban Style"', 59.99, 'Modische Sneaker mit atmungsaktivem Obermaterial.', 'active', 30, 'new arrival', "assets/img/sneaker.jpg"),
(3, 'PROD005', 'Stiefel "Winter Warm"', 89.99, 'Wasserdichte Winterstiefel mit warmem Innenfutter.', 'active', 20, NULL, "assets/img/boots.jpg"),
(2, 'PROD006', 'Sonnenbrille "Aviator"', 39.99, 'Klassische Aviator-Sonnenbrille mit UV-Schutz.', 'active', 60, NULL, "assets/img/sunglasses.jpg");

UPDATE products SET image_url = "assets/img/t-shirt.jpg" WHERE id = 1;
UPDATE products SET category_id = 13 WHERE id = 1;
UPDATE products SET category_id = 17 WHERE id = 2;
UPDATE products SET category_id = 23 WHERE id = 3;
UPDATE products SET category_id = 11 WHERE id = 4;
UPDATE products SET category_id = 11 WHERE id = 5;
UPDATE products SET category_id = 21 WHERE id = 6;

INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(10, 'PROD007', 'Stiefel Bootsy', 34.99, 'Robuster Stiefel mit warmer Fütterung', 'active', 80, 'new arrival', "assets/img/bootsy.jpg");


INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status) VALUES
(14, 'PROD008', 'Top "Melinda"', 39.90, 'Luftiges Top aus weichem Strick – perfekt für Frühling und Sommer.', 'active', 45, NULL);

--Damenkleider
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(16, 'PROD009', 'Businesskleid "Maria', 79.90, 'Elegantes Businesskleid mit tailliertem Schnitt und dezentem Muster.', 'active', 25, NULL, "assets/img/dress_business.png"),
(16, 'PROD010', 'Abendkleid "Sophia"', 129.90, 'Glamouröses Abendkleid mit funkelnden Details und fließendem Stoff.', 'active', 15, 'bestseller', "assets/img/dress_ballgown.png"),
(16, 'PROD011', 'Sommerkleid "Lena"', 59.90, 'Leichtes Sommerkleid mit floralem Muster und luftiger Passform.', 'active', 40, NULL, NULL);
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(11, 'Gelb', '#FFFF00', "assets/img/dress_summer_gelb.png"),
(11, 'Orange', '#FFA500', "assets/img/dress_summer_orange.png"),
(11, 'Pink', '#FFC0CB', "assets/img/dress_summer_pink.png");

--Herrenschuhe
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(10, 'PROD012', 'Businessschuhe "Alexander"', 99.90, 'Elegante Businessschuhe aus hochwertigem Leder mit klassischem Design.', 'active', 30, NULL, NULL),
(10, 'PROD013', 'Sneaker "Maximilian"', 69.90, 'Bequeme Sneaker mit sportlichem Look und atmungsaktivem Material.', 'active', 50, 'new arrival', "assets/img/male_sportshoe.png"),
(10, 'PROD014', 'Sandale "Leon"', 79.90, 'Modische Sandalen mit trendigem Design und optimalem Tragekomfort.', 'active', 40, NULL, "assets/img/male_sandale.png");
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(12, 'Schwarz', '#000000', "assets/img/male_dressshoe_black.png"),
(12, 'Braun', '#8B4513', "assets/img/male_dressshoe_brown.png");

--Damenschuhe
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(11, 'PROD015', 'High Heels "Isabella"', 89.90, 'Elegante High Heels mit stilvollem Design und bequemer Passform.', 'active', 20, 'bestseller', NULL),
(11, 'PROD016', 'Sandale "Emilia"', 59.90, 'Leichte Sandalen mit trendigem Look und optimalem Tragekomfort.', 'active', 35, NULL, "assets/img/female_sandale.png"),
(11, 'PROD017', 'Sneaker "Lilly"', 69.90, 'Modische Sneaker mit sportlichem Design und atmungsaktivem Material.', 'active', 45, 'new arrival', "assets/img/female_sneaker.png");
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(15, 'Pink', '#FFC0CB', "assets/img/female_dressshoe_pink.png"),
(15, 'Blau', '#0000FF', "assets/img/female_dressshoe_blue.png");

--Kinderschuhe
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(12, 'PROD018', 'Kindersneaker "Tommy"', 39.90, 'Bequeme Kindersneaker mit buntem Design und robustem Material.', 'active', 60, 'new arrival', "assets/img/kids_sneaker.png"),
(12, 'PROD019', 'Kindersandale "Sophie"', 29.90, 'Leichte Kindersandalen mit fröhlichem Look und optimalem Tragekomfort.', 'active', 50, NULL, "assets/img/kids_sandale.png"),
(12, 'PROD020', 'Kinderstiefel "Ben"', 49.90, 'Robuste Kinderstiefel mit warmem Innenfutter und rutschfester Sohle.', 'active', 40, NULL, NULL);
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(20, 'Blau', '#0000FF', "assets/img/kids_gummistiefel_blue.png"),
(20, 'Gelb', '#FFFF00', "assets/img/kids_gummistiefel_gelb.png"),
(20, 'Pink', '#FFC0CB', "assets/img/kids_gummistiefel_pink.png");

--Herrenshirts
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(13, 'PROD021', 'Herrenhemd "Oliver"', 49.90, 'Klassisches Herrenhemd aus hochwertiger Baumwolle mit modernem Schnitt.', 'active', 55, NULL, "assets/img/male_business_shirt.png"),
(13, 'PROD022', 'T-Shirt "Felix"', 29.90, 'Bequemes T-Shirt mit stylischem Print und weichem Material.', 'active', 70, 'bestseller', "assets/img/male_shirt_short.png"),
(13, 'PROD024', 'Longsleeve "Jan"', 39.90, 'Lässiges Longsleeve mit Rundhalsausschnitt und angenehmem Tragegefühl.', 'active', 65, NULL, NULL);
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(23, 'Weiß', '#FFFFFF', "assets/img/male_longsleeve_white.png"),
(23, 'Grau', '#808080', "assets/img/male_longsleeve_gray.png"),
(23, 'Braun', '#5B3A29', "assets/img/male_longsleeve_brown.png");

--Damenshirts
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(14, 'PROD025', 'Bluse "Anna"', 59.90, 'Elegante Bluse aus fließendem Stoff mit femininer Passform.', 'active', 40, NULL, NULL),
(14, 'PROD026', 'T-Shirt "Laura"', 29.90, 'Bequemes T-Shirt mit modischem Print und weichem Material.', 'active', 75, 'bestseller', "assets/img/female_t-shirt_short.png"),
(14, 'PROD027', 'Longsleeve "Sophie"', 39.90, 'Lässiges Longsleeve mit Rundhalsausschnitt und angenehmem Tragegefühl.', 'active', 60, NULL, "assets/img/female_shirt_long.png");
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES
(24, 'Pink', '#FFC0CB', "assets/img/female_blouse_pink.png"),
(24, 'Weiß', '#FFFFFF', "assets/img/female_blouse_white.png");

--Kindershirts
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(15, 'PROD028', 'T-Shirt "Luca"', 19.90, 'Bequemes Kindershirt mit buntem Print und weichem Material.', 'active', 80, 'new arrival', NULL),
(15, 'PROD029', 'Shirt "Mia"', 19.90, 'Lässiges Kindershirt mit fröhlichem Fee-Design und angenehmem Tragegefühl.', 'active', 70, NULL, "assets/img/kids_shirt_red.png");
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(27, 'Blau', '#0000FF', "assets/img/kids_shirt_blue.png"),
(27, 'Grün', '#008000', "assets/img/kids_shirt_green.png");

--Herrenhosen
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(17, 'PROD030', 'Cargoshorts "Tim"', 59.90, 'Robuste Cargohose mit vielen Taschen und bequemem Schnitt.', 'active', 45, NULL, NULL),
(17, 'PROD031', 'Jeans "Paul"', 69.90, 'Modische Jeans mit Straight Leg Schnitt und stylischem Waschungseffekt.', 'active', 50, NULL, "assets/img/male_jeans.png"),
(17, 'PROD032', 'Anzughose "Jan"', 64.90, 'Elegante Businesshose aus hochwertigem Material mit modernem Schnitt.', 'active', 40, 'bestseller', "assets/img/male_pants_business.png");
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(29, 'Braun', '#5B3A29', "assets/img/male_pants_cargo_brown.png"),
(29, 'Blau', '#0000FF', "assets/img/male_pants_cargo_blue.png"),
(29, 'Schwarz', '#000000', "assets/img/male_pants_cargo_black.png");

--Damenhosen
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(18, 'PROD033', 'Yogapants "Eva"', 49.90, 'Bequeme Yogapants aus elastischem Material mit hohem Bund.', 'active', 55, 'new arrival', "assets/img/female_pants_yoga.png"),
(18, 'RPOD034', 'Jeans "Clara"', 69.90, 'Stylische Jeans mit Skinny Fit Schnitt und modischer Waschung.', 'active', 60, NULL, "assets/img/female_jeans_skinny.png"),
(18, 'PROD035', 'Short "Nina"', 79.90, 'Mom Jeans Short mit hohem Bund.', 'active', 45, NULL, NULL);
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(34, 'Blau', '#0000FF', "assets/img/female_pants_shorts_blue.png"),
(34, 'Weiß', '#FFFFFF', "assets/img/female_pants_shorts_white.png"),
(34, 'Grau', '#808080', "assets/img/female_pants_shorts_gray.png");

--Kinderhosen
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(19, 'PROD036', 'Stoffhose "Leo"', 39.90, 'Niedliche Stoffhose aus robustem Leinen mit Streifen.', 'active', 70, NULL, "assets/img/kids_pants_stripe.png"),
(19, 'PROD037', 'Jeans "Simplissimus"', 34.90, 'Bequeme Jeans mit elastischem Bund und widerstandsfähigem Stoff', 'active', 65, 'bestseller', NULL),
(19, 'PROD038', 'Shorts "Lina"', 29.90, 'Lässige Shorts aus leichtem Material – perfekt für warme Tage.', 'active', 80, NULL, "assets/img/kids_pants_shorts.png");
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(36, 'Blau', '#0000FF', "assets/img/kids_pants_jeans_blue.png"),
(36, 'Grau', '#808080', "assets/img/kids_pants_jeans_gray.png"),
(36, 'Weiß', '#FFFFFF', "assets/img/kids_pants_jeans_white.png");

--Herrenbrillen
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(20, 'PROD039', 'Sonnenbrille "Dominik"', 49.90, 'Modische Sonnenbrille mit UV-Schutz und stylischem Design.', 'active', 60, NULL, NULL),
(20, 'PROD040', 'Lesebrille "Sebastian"', 59.90, 'Elegante Lesebrille mit leichtem Rahmen und klaren Gläsern.', 'active', 40, 'new arrival', "assets/img/male_glasses_classic.png");
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(38, 'Schwarz', '#000000', "assets/img/male_glasses_sun_black.png"),
(38, 'Grün', '#008000', "assets/img/male_glasses_sun_green.png"),
(38, 'Weiß', '#FFFFFF', "assets/img/male_glasses_sun_white.png");

--Damenbrillen
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(21, 'PROD041', 'Sonnenbrille "Vanessa"', 49.90, 'Stylische Sonnenbrille mit UV-Schutz und trendigem Design.', 'active', 55, 'bestseller', NULL),
(21, 'PROD042', 'Lesebrille "Charlotte"', 59.90, 'Modische Lesebrille mit leichtem Rahmen und klaren Gläsern.', 'active', 35, NULL, "assets/img/female_glasses_simple.png");
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(40, 'Pink', '#FFC0CB', "assets/img/female_glasses_sun_pink.png"),
(40, 'Gelb', '#FFFF00', "assets/img/female_glasses_sun_gelb.png");

--Kinderbrillen
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(22, 'PROD043', 'Sonnenbrille "Herz"', 29.90, 'Bunte Sonnenbrille mit UV-Schutz und kindgerechtem Design.', 'active', 70, 'new arrival', NULL),
(22, 'PROD044', 'Brille "Nemo"', 39.90, 'Lustige Kinderbrille mit leichtem Rahmen und klaren Gläsern.', 'active', 50, NULL, "assets/img/kids_glasses_simple.png");
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(42, 'Grün', '#008000', "assets/img/kids_glasses_heart_green.png"),
(42, 'Rot', '#FF0000', "assets/img/kids_glasses_heart_red.png");

--Herrengürtel
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(23, 'PROD045', 'Ledergürtel "Moritz"', 39.90, 'Hochwertiger Ledergürtel mit klassischer Schnalle und elegantem Schnitt, ideal fürs Business.', 'active', 80, NULL, "assets/img/male_belt_1.png"),
(23, 'PROD046', 'Breiter Gürtel "Niklas"', 44.90, 'Robuster breiter Gürtel aus echtem Leder, perfekt für den lässigen Look.', 'active', 60, 'bestseller', NULL);
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES
(45, 'Schwarz', '#000000', "assets/img/male_belt_2_black.png"),
(45, 'Braun', '#8B4513', "assets/img/male_belt_2_brown.png"),
(45, 'Grau', '#808080', "assets/img/male_belt_2_gray.png");

--Damengürtel
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(24, 'PROD047', 'Flechtgürtel "Sophia"', 39.90, 'Eleganter Ledergürtel mit modischer Schnalle und femininer Note, ideal für Kleider und Röcke.', 'active', 70, 'new arrival', "assets/img/female_belt_2.png"),
(24, 'PROD048', 'Klassischer Gürtel "Lena"', 34.90, 'Gürtel aus hochwertigem Leder mit runder Schnalle, perfekt für den Alltag.', 'active', 50, NULL, NULL);
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(47, 'Braun', '#8B4513', "assets/img/female_belt_1_brown.png"),
(47, 'Grau', '#808080', "assets/img/female_belt_1_gray.png"),
(47, 'Rot', '#FF0000', "assets/img/female_belt_1_red.png");

--Kinderürtel
INSERT INTO products (category_id, product_number, name, price, description, status, stock_quantity, special_status, image_url) VALUES
(25, 'PROD049', 'Kindergürtel "Amore"', 19.90, 'Schöner Kindergürtel mit kindgerechtem Design und herzförmiger Schnalle.', 'active', 90, NULL, "assets/img/kids_belt_heart.png"),
(25, 'PROD050', 'Kindergürtel "Mia"', 24.90, 'Niedlicher Ledergürtel mit schlichter Schnalle und Sternmuster.', 'active', 80, 'bestseller', NULL);
INSERT INTO product_colors (product_id, color_name, color_hex, image_url) VALUES 
(49, 'Blau', '#0000FF', "assets/img/kids_belt_stars_blue.png"),
(49, 'Grün', '#008000', "assets/img/kids_belt_stars_green.png"),
(49, 'Orange', '#FFA500', "assets/img/kids_belt_stars_orange.png");