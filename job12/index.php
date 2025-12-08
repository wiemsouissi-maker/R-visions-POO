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

$product->create();

$product->setName('T-shirt 232');
$product->setQuantity(24);

$product->update();
