<?php

require_once 'Product.php';
require_once 'Category.php';

$product = new Product();
$result = $product->findOneById(7);

if ($result !== false) {
    echo "Produit trouvé: " . $product->getName() . "\n";
    echo "Prix: " . $product->getPrice() . "\n";
    var_dump($product);
} else {
    echo "Produit non trouvé\n";
}

$product2 = new Product();
$result2 = $product2->findOneById(999);

if ($result2 !== false) {
    echo "Produit trouvé: " . $product2->getName() . "\n";
} else {
    echo "Produit avec l'id 999 non trouvé\n";
}
