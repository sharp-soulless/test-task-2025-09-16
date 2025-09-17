<?php

namespace App\Entities;

use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;

#[Entity]
#[Table(name: 'products')]
class Product
{
    #[Id]
    #[Column]
    #[GeneratedValue]
    public int|null $id = null {
        get {
            return $this->id;
        }
    }

    #[Column(length: 150)]
    public string $title {
        get {
            return $this->title;
        }
        set {
            $this->title = $value;
        }
    }

    #[Column]
    public float $price {
        get {
            return $this->price;
        }
        set {
            $this->price = $value;
        }
    }
}
