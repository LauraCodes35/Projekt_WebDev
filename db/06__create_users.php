<?php
// SQLite öffnen
$db = new SQLite3(__DIR__ . '/shop_db.db');

// Gemeinsames INSERT-Statement vorbereiten
$stmt = $db->prepare("
    INSERT INTO users (
        email,
        password_hash,
        role,
        first_name,
        last_name,
        street,
        zip,
        city,
        country,
        customer_preference
    ) VALUES (
        :email,
        :password_hash,
        :role,
        :first_name,
        :last_name,
        :street,
        :zip,
        :city,
        :country,
        :customer_preference
    )
");

// -----------------------------------------
// 1) ADMIN
// -----------------------------------------
$stmt->bindValue(':email', 'admin@myshop.de', SQLITE3_TEXT);
$stmt->bindValue(':password_hash', password_hash('Nexus317##', PASSWORD_DEFAULT), SQLITE3_TEXT);
$stmt->bindValue(':role', 'admin', SQLITE3_TEXT);
$stmt->bindValue(':first_name', 'Marie', SQLITE3_TEXT);
$stmt->bindValue(':last_name', 'Becker', SQLITE3_TEXT);

// Leere Felder
$stmt->bindValue(':street', null, SQLITE3_NULL);
$stmt->bindValue(':zip', null, SQLITE3_NULL);
$stmt->bindValue(':city', null, SQLITE3_NULL);
$stmt->bindValue(':country', null, SQLITE3_NULL);
$stmt->bindValue(':customer_preference', null, SQLITE3_NULL);

$stmt->execute();


// -----------------------------------------
// 2) Kunde Max Musterknabe
// -----------------------------------------
$stmt->bindValue(':email', 'max.musterknabe@musterdienst.de', SQLITE3_TEXT);
$stmt->bindValue(':password_hash', password_hash('Piripiri123', PASSWORD_DEFAULT), SQLITE3_TEXT);
$stmt->bindValue(':role', 'customer', SQLITE3_TEXT);
$stmt->bindValue(':first_name', 'Max', SQLITE3_TEXT);
$stmt->bindValue(':last_name', 'Musterknabe', SQLITE3_TEXT);

// Adressdaten
$stmt->bindValue(':street', 'Mustergässchen', SQLITE3_TEXT);
$stmt->bindValue(':zip', '12345', SQLITE3_TEXT);
$stmt->bindValue(':city', 'Vorzeigestadt', SQLITE3_TEXT);
$stmt->bindValue(':country', 'Deutschland', SQLITE3_TEXT);

// Kategorien-ID 13
$stmt->bindValue(':customer_preference', 13, SQLITE3_INTEGER);

$stmt->execute();


// -----------------------------------------
// 3) Kunde Maya Musterfrau
// -----------------------------------------
$stmt->bindValue(':email', 'maya.musterfrau@musterdienst.de', SQLITE3_TEXT);
$stmt->bindValue(':password_hash', password_hash('Schildkrötenpanzer', PASSWORD_DEFAULT), SQLITE3_TEXT);
$stmt->bindValue(':role', 'customer', SQLITE3_TEXT);
$stmt->bindValue(':first_name', 'Maya', SQLITE3_TEXT);
$stmt->bindValue(':last_name', 'Musterfrau', SQLITE3_TEXT);

// Adressdaten
$stmt->bindValue(':street', 'Vorzeigeallee', SQLITE3_TEXT);
$stmt->bindValue(':zip', '54321', SQLITE3_TEXT);
$stmt->bindValue(':city', 'Musterdörfchen', SQLITE3_TEXT);
$stmt->bindValue(':country', 'Deutschland', SQLITE3_TEXT);

// Kategorien-ID 5
$stmt->bindValue(':customer_preference', 5, SQLITE3_INTEGER);

$stmt->execute();


echo "Alle User erfolgreich angelegt.";
?>