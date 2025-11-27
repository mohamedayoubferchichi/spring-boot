<?php

require __DIR__ . '/vendor/autoload.php';

use MongoDB\Client;

// MongoDB connection
$mongoUrl = 'mongodb://localhost:27017';
$mongoDb = 'symfony_search';

echo "Connecting to MongoDB...\n";
$client = new Client($mongoUrl);
$database = $client->selectDatabase($mongoDb);

// Clear existing data
echo "Clearing existing data...\n";
$database->dropCollection('articles');
$database->dropCollection('categories');

// Get collections
$categoriesCollection = $database->selectCollection('categories');
$articlesCollection = $database->selectCollection('articles');

// Insert categories
echo "Creating categories...\n";
$category1 = $categoriesCollection->insertOne(['titre' => 'smartphones']);
$category2 = $categoriesCollection->insertOne(['titre' => 'catégorie 2']);
$category3 = $categoriesCollection->insertOne(['titre' => 'électronique']);

$cat1Id = (string) $category1->getInsertedId();
$cat2Id = (string) $category2->getInsertedId();
$cat3Id = (string) $category3->getInsertedId();

echo "Categories created:\n";
echo "  - smartphones (ID: $cat1Id)\n";
echo "  - catégorie 2 (ID: $cat2Id)\n";
echo "  - électronique (ID: $cat3Id)\n";

// Insert articles
echo "\nCreating articles...\n";
$articlesCollection->insertOne([
    'nom' => 'samsung galaxy',
    'prix' => 2555,
    'category_id' => $cat2Id
]);

$articlesCollection->insertOne([
    'nom' => 'iphox XR plus',
    'prix' => 4000,
    'category_id' => $cat1Id
]);

$articlesCollection->insertOne([
    'nom' => 'MacBook Pro',
    'prix' => 3500,
    'category_id' => $cat3Id
]);

$articlesCollection->insertOne([
    'nom' => 'iPad Air',
    'prix' => 1500,
    'category_id' => $cat3Id
]);

$articlesCollection->insertOne([
    'nom' => 'AirPods Pro',
    'prix' => 800,
    'category_id' => $cat3Id
]);

echo "Articles created:\n";
echo "  - samsung galaxy (2555€, catégorie 2)\n";
echo "  - iphox XR plus (4000€, smartphones)\n";
echo "  - MacBook Pro (3500€, électronique)\n";
echo "  - iPad Air (1500€, électronique)\n";
echo "  - AirPods Pro (800€, électronique)\n";

echo "\n✓ Test data initialized successfully!\n";
echo "\nYou can now run the Symfony server:\n";
echo "  php -S 127.0.0.1:8000 -t public\n";
