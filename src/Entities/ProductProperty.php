<?php

namespace App\Entities;

use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\JoinColumn;
use Doctrine\ORM\Mapping\ManyToOne;
use Doctrine\ORM\Mapping\Table;

#[Entity]
#[Table(name: 'product_properties')]
class ProductProperty
{
    #[Id]
    #[Column]
    #[GeneratedValue]
    public int|null $id = null {
        get {
            return $this->id;
        }
    }

    #[ManyToOne(targetEntity: Product::class)]
    #[JoinColumn(name: 'product_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    public Product $product {
        get {
            return $this->product;
        }
        set(Product $value) {
            $this->product = $value;
        }
    }

    #[Column(length: 50)]
    public string $name {
        get {
            return $this->name;
        }
        set {
            $this->name = $value;
        }
    }

    #[Column(length: 100)]
    public string $value {
        get {
            return $this->value;
        }
        set {
            $this->value = $value;
        }
    }

}