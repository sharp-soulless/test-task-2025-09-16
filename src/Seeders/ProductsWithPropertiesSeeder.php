<?php

namespace App\Seeders;

use App\Entities\Product;
use App\Entities\ProductProperty;
use Doctrine\ORM\EntityManagerInterface;

class ProductsWithPropertiesSeeder
{
    /**
     * @param EntityManagerInterface $em
     */
    public function __construct(
        protected EntityManagerInterface $em,
    ) {
    }

    public function run(): void
    {
        $countProducts = 5;

        $mockProducts = ['ball', 'dumbbell', 'jump rope'];
        $properties = [
            'weight' => range(1, 50, 3),
            'producer',
            'size' => range(1, 100, 4),
            'color' => ['red', 'green', 'blue', 'yellow', 'purple', 'pink']
        ];

        for ($i = 0; $i < $countProducts; $i++) {
            $name = $mockProducts[$i % count($mockProducts)]  . ' ' . floor($i / count($mockProducts));

            if (! ($product = $this->em->getRepository(Product::class)->findOneByTitle($name))) {
                $product = new Product();
                $product->title = $name;
            }

            $product->price = rand(150, 30000) / 100;
            if (! $product->id) {
                $this->em->persist($product);
                $this->em->flush();
                $product = $this->em->getRepository(Product::class)->findOneByTitle($name);
            }

            foreach ($properties as $property => $value) {
                if (
                    ! (
                        $propertyEntity = $this->em->getRepository(ProductProperty::class)->findOneBy([
                            'product' => $product,
                            'name' => $property
                        ])
                    )
                ) {
                    $propertyEntity = new ProductProperty();
                    $propertyEntity->product = $product;
                    $propertyEntity->name = $property;
                }

                $propertyEntity->value = match ($property) {
                    'weight' => $value[array_rand($value)] . ' kg',
                    'size' => $value[array_rand($value)] . 'x' . $value[array_rand($value)] . ' cm',
                    default => is_array($value) ? $value[array_rand($value)] : $value . ' ' . $i,
                };

                if (! $propertyEntity->id) {
                    $this->em->persist($propertyEntity);
                }
            }
        }
        $this->em->flush();
    }
}