<?php

namespace App\Repository;

use App\Entity\Warehouse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Warehouse>
 */
class WarehouseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Warehouse::class);
    }

    /**
     * Все склады по алфавиту — для выпадающих списков и проверок.
     *
     * @return Warehouse[]
     */
    public function findAllOrderedByName(): array
    {
        return $this->createQueryBuilder('w')
            ->orderBy('w.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Все склады вместе с количеством товаров на каждом.
     *
     * Запрос считает товары прямо в базе (LEFT JOIN + COUNT + GROUP BY),
     * поэтому не делает отдельный запрос на каждый склад.
     *
     * @return array<int, array{warehouse: Warehouse, productCount: int}>
     */
    public function findAllWithProductCount(): array
    {
        $rows = $this->createQueryBuilder('w')
            ->select('w', 'COUNT(p.id) AS productCount')
            ->leftJoin('w.products', 'p')
            ->groupBy('w.id')
            ->orderBy('w.name', 'ASC')
            ->getQuery()
            ->getResult();

        // Приводим результат к удобному виду: склад и целое число товаров
        return array_map(
            static fn (array $row): array => [
                'warehouse' => $row[0],
                'productCount' => (int) $row['productCount'],
            ],
            $rows
        );
    }
}
