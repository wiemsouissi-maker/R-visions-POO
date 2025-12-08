<?php

require_once 'Product.php';
require_once 'Category.php';

$product = new Product(
    null,
    'T-shirt',
    ['https://picsum.photos/200/300'],
    1000,
    'A beautiful T-shirt',
    10,
    new DateTime(),
    new DateTime()
);

$result = $product->create();

if ($result !== false) {
    echo "Produit créé avec l'ID: " . $product->getId() . "\n";
    var_dump($product);
} else {
    echo "Erreur lors de la création du produit\n";
}
