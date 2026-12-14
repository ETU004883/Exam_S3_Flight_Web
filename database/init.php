
<?php

$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('DROP TABLE IF EXISTS livreur');

$pdo->exec('CREATE TABLE livreur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)');
$pdo->exec('DROP TABLE IF EXISTS livraison');

$pdo->exec('CREATE TABLE livraison(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_livreur INTEGER FOREIGN KEY REFERENCES livreur(id),
    date_livraison DATE NOT NULL,
    heure TEXT NOT NULL
    kilomètresEffectués INTEGER NOT NULL,
    montantRecette DECIMAL,
    montantCarburant DECIMAL
)');

$st = $pdo->prepare('INSERT INTO livreur (nom) VALUES (?)');
foreach ([
    ['Rakoto'],
    ['Rabe' ],
    ['Randria'],
    ['Razafy'],
] as $row) { $st->execute($row); }
echo "Base créée : database/app.sqlite\n";


