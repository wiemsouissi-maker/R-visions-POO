<?php

require_once 'Product.php';
require_once 'Category.php';

$category = new Category(
    1,
    'Clothing',
    'Clothing category',
    new DateTime(),
    new DateTime()
);

$product = new Product(
    1,
    'T-shirt',
    ['https://picsum.photos/200/300'],
    1000,
    'A beautiful T-shirt',
    10,
    new DateTime(),
    new DateTime(),
    $category->getId()
);

var_dump($category);
var_dump($product);
var_dump($product->getCategoryId());
