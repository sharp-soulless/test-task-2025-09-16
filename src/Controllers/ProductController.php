<?php

namespace App\Controllers;

use App\Contracts\Controller;
use App\Entities\Product;
use App\Entities\ProductProperty;
use App\Facades\Http\Request;
use App\Facades\Http\Response;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;

class ProductController extends Controller
{
    /**
     * @param Request $request
     * @return Response
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function import(Request $request): Response
    {
        $data = $request->all();
        $imported = 0;

        foreach ($data as $item) {
            if (! ($product = $this->em->getRepository(Product::class)->findOneByTitle($item['title']))) {
                $product = new Product();
                $product->title = $item['title'];
            }

            $product->price = $item['price'];
            if (! $product->id) {
                $this->em->persist($product);
                $this->em->flush();
                $imported++;
            }

            foreach ($item['properties'] as $property => $value) {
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

                $propertyEntity->value = $value;

                if (! $propertyEntity->id) {
                    $this->em->persist($propertyEntity);
                }
            }
        }
        $this->em->flush();

        return new Response(['imported' => $imported], Response::HTTP_OK, [Response::CONTENT_TYPE_JSON]);
    }
}