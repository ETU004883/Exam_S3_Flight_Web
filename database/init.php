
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

$st = $pdo->prepare('INSERT INTO livraison (id_livreur,date_livraison,heure,kilomètresEffectués,montantRecette,montantCarburant)
 VALUES (?,?,?,?,?,?)');
foreach ([
    [1,'2026-12-01','11:01',12,15000,2500],
    [2,'2026-12-01','14:11',18,19000,2900],
    [2,'2026-12-02','09:21',2,2000,1000],
    [1,'2026-12-03','18:36',5,30000,1000],
    [3,'2026-12-03','15:45',10,10000,2100],
    [3,'2026-12-04','08:26',6,65000,1800],

] as $row) { $st->execute($row); }



echo "Base créée : database/app.sqlite\n";


