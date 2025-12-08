<?php

require_once 'Product.php';
require_once 'Category.php';

$pdo = new PDO('mysql:host=localhost;dbname=draft_shop;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $pdo->prepare('SELECT * FROM product WHERE id = :id');
$stmt->execute(['id' => 7]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($data) {
    $product = new Product();
    $product->setId($data['id']);
    $product->setName($data['name']);
    $product->setPhotos(json_decode($data['photos'], true));
    $product->setPrice($data['price']);
    $product->setDescription($data['description']);
    $product->setQuantity($data['quantity']);
    $product->setCreatedAt(new DateTime($data['created_at']));
    $product->setUpdatedAt(new DateTime($data['updated_at']));
    $product->setCategoryId($data['category_id']);

    $category = $product->getCategory();

    echo "Produit: " . $product->getName() . "\n";
    if ($category) {
        echo "Catégorie: " . $category->getName() . "\n";

        $products = $category->getProducts();
        echo "Nombre de produits dans cette catégorie: " . count($products) . "\n";

        foreach ($products as $p) {
            echo "- " . $p->getName() . "\n";
        }
    }
} else {
    echo "Produit avec l'id 7 non trouvé\n";
}
