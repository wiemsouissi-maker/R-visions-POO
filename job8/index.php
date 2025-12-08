<?php

require_once 'Product.php';
require_once 'Category.php';

$product = new Product();
$products = $product->findAll();

echo "Nombre de produits: " . count($products) . "\n\n";

foreach ($products as $p) {
    echo "ID: " . $p->getId() . " - " . $p->getName() . " - " . $p->getPrice() . " centimes\n";
}
