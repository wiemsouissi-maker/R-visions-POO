<?php

require_once 'Product.php';

$product = new Product(
    1,
    'T-shirt',
    ['https://picsum.photos/200/300'],
    1000,
    'A beautiful T-shirt',
    10,
    new DateTime(),
    new DateTime()
);

var_dump($product);
var_dump($product->getName());
var_dump($product->getPrice());

$product->setName('T-shirt 232');
$product->setQuantity(24);

var_dump($product->getName());
var_dump($product->getQuantity());
