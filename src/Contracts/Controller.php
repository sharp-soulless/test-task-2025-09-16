<?php

namespace App\Contracts;

use Doctrine\ORM\EntityManager;

abstract class Controller
{
    public function __construct(
        protected EntityManager $em
    ) {
    }
}
