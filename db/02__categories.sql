--Daten einfügen
--Kategorien erstellen
INSERT INTO categories (name, category_number, category_status, parent_id) VALUES
('Kleidung', 'CAT001', 'active', NULL),
('Accessoires', 'CAT002', 'active', NULL),
('Schuhe', 'CAT003', 'active', 1);


INSERT INTO categories (name, category_number, category_status, parent_id) VALUES
('Herren_Kleidung', 'CAT001A', 'active', 1),
('Damen_Kleidung', 'CAT001B', 'active', 1),
('Kinder_Kleidung', 'CAT001C', 'active', 1),
('Herren_Accessoires', 'CAT002A', 'active', 2),
('Damen_Accessoires', 'CAT002B', 'active', 2),
('Kinder_Accessoires', 'CAT002C', 'active', 2),
('Herren_Schuhe', 'CAT003A', 'active', 3),
('Damen_Schuhe', 'CAT003B', 'active', 3),
('Kinder_Schuhe', 'CAT003C', 'active', 3),
('Shirts_Herren', 'CAT001A1', 'active', 4),
('Shirts_Damen', 'CAT001B1', 'active', 5),
('Shirts_Kinder', 'CAT001C1', 'active', 6),
('Kleider', 'CAT001B2', 'active', 5),
('Hosen_Herren', 'CAT001A2', 'active', 4),
('Hosen_Damen', 'CAT001B3', 'active', 5),
('Hosen_Kinder', 'CAT001C2', 'active', 6),
('Brillen_Herren', 'CAT002A1', 'active', 7),
('Brillen_Damen', 'CAT002B1', 'active', 8),
('Brillen_Kinder', 'CAT002C1', 'active', 9),
('Gürtel_Herren', 'CAT002A2', 'active', 7),
('Gürtel_Damen', 'CAT002B2', 'active', 8),
('Gürtel_Kinder', 'CAT002C2', 'active', 9);


--Vereinheitlichen der Präfixe für FILTER

UPDATE categories SET name = 'Herren_Shirts' WHERE name = 'Shirts_Herren';
UPDATE categories SET name = 'Damen_Shirts'  WHERE name = 'Shirts_Damen';
UPDATE categories SET name = 'Kinder_Shirts' WHERE name = 'Shirts_Kinder';

UPDATE categories SET name = 'Damen_Kleider' WHERE name = 'Kleider';

UPDATE categories SET name = 'Herren_Hosen' WHERE name = 'Hosen_Herren';
UPDATE categories SET name = 'Damen_Hosen'  WHERE name = 'Hosen_Damen';
UPDATE categories SET name = 'Kinder_Hosen' WHERE name = 'Hosen_Kinder';

UPDATE categories SET name = 'Herren_Brillen' WHERE name = 'Brillen_Herren';
UPDATE categories SET name = 'Damen_Brillen'  WHERE name = 'Brillen_Damen';
UPDATE categories SET name = 'Kinder_Brillen' WHERE name = 'Brillen_Kinder';

UPDATE categories SET name = 'Herren_Gürtel' WHERE name = 'Gürtel_Herren';
UPDATE categories SET name = 'Damen_Gürtel'  WHERE name = 'Gürtel_Damen';
UPDATE categories SET name = 'Kinder_Gürtel' WHERE name = 'Gürtel_Kinder';

INSERT INTO categories (name, category_number, category_status, parent_id) VALUES
('Jacken_Herren', 'CAT001A3', 'active', 4);



