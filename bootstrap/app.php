<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;

$config = ORMSetup::createAttributeMetadataConfig([__DIR__ . '/../src/Entities']);
$config->enableNativeLazyObjects(true);

$configParams = [
    'driver' => 'pdo_sqlite',
    'path' => 'database/database.sqlite',
];

$connection = DriverManager::getConnection($configParams, $config);
$entityManager = new EntityManager($connection, $config);
