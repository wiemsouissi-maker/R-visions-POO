<?php
// Inclure la définition de la classe
require 'Product.php';

// 1. Création d'une instance de DateTime pour la création
$now = new DateTime();

// 2. Création de l'objet Product en passant les valeurs au constructeur
$book = new Product(
    1,
    "Le Guide du Développeur PHP",
    ["/images/book-cover.jpg", "/images/book-back.jpg"],
    2999, // 29.99€ (si on stocke en centimes)
    "Un guide complet pour maîtriser le développement en PHP moderne.",
    50,
    $now,
    $now // Initialement, updatedAt est égal à createdAt
);

echo "## 📖 État initial de l'objet 'book' :\n";
var_dump($book);

echo "\n--- Getters : Accéder aux propriétés ---\n";
echo "ID: " . $book->getId() . "\n";
echo "Nom: " . $book->getName() . "\n";
echo "Prix: " . $book->getPrice() . " (centimes)\n";
echo "Quantité en stock: " . $book->getQuantity() . "\n";
echo "Créé le: " . $book->getCreatedAt()->format('Y-m-d H:i:s') . "\n";

echo "\n--- Setters : Modifier les propriétés ---\n";
// Modification du nom et de la quantité
$book->setName("Le Nouveau Guide du Développeur PHP 8");
$book->setQuantity(45); // 5 exemplaires vendus
$book->setPrice(3499); // Nouveau prix

echo "\n## ✨ État après modification :\n";
var_dump($book);

echo "\n--- Vérification après modification (avec getters) ---\n";
echo "Nouveau Nom: " . $book->getName() . "\n";
echo "Nouvelle Quantité: " . $book->getQuantity() . "\n";
echo "Nouveau Prix: " . $book->getPrice() . " (centimes)\n";
echo "Mis à jour le: " . $book->getUpdatedAt()->format('Y-m-d H:i:s') . "\n";
