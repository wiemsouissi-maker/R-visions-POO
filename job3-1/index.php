<?php

require_once 'Product.php';
require_once 'Category.php';

$product1 = new Product(
    null,
    'T-shirt',
    ['https://picsum.photos/200/300'],
    1000,
    'A beautiful T-shirt',
    10,
    new DateTime(),
    new DateTime()
);

$product2 = new Product();

var_dump($product1);
var_dump($product2);
