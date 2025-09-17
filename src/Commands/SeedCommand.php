<?php

namespace App\Commands;

use App\Seeders\ProductsWithPropertiesSeeder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand('seed')]
class SeedCommand extends Command
{
    public function __construct(
        protected EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        new ProductsWithPropertiesSeeder($this->em)->run();

        return Command::SUCCESS;
    }
}