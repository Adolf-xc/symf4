<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * Все товары с сразу подгруженными складами.
     *
     * @return Product[]
     */
    public function findAllWithWarehouse(): array
    {
        return $this->createQueryBuilder('p')
            // Заодно подгружаем склад, чтобы не было лишних запросов в шаблоне
            ->addSelect('w')
            ->leftJoin('p.warehouse', 'w')
            ->orderBy('p.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
