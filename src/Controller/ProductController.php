<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use App\Repository\WarehouseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Интерфейсы для товаров: список с указанием склада и добавление на склад.
 */
#[Route('/products')]
class ProductController extends AbstractController
{
    /**
     * Список всех товаров с их данными и названием склада.
     */
    #[Route('', name: 'app_product_index', methods: ['GET'])]
    public function index(
        ProductRepository $productRepository,
        WarehouseRepository $warehouseRepository
    ): Response {
        return $this->render('products/index.html.twig', [
            'products' => $productRepository->findAllWithWarehouse(),
            'warehousesCount' => $warehouseRepository->count([]),
        ]);
    }

    /**
     * Добавление товара на склад.
     *
     * Склад можно передать в адресной строке: /products/new?warehouse=1 —
     * тогда он будет выбран в форме автоматически.
     */
    #[Route('/new', name: 'app_product_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        WarehouseRepository $warehouseRepository
    ): Response {
        $product = new Product();

        // Если перешли со страницы конкретного склада — подставляем его в форму
        $warehouseId = $request->query->getInt('warehouse');
        $preselectedWarehouse = $warehouseId > 0 ? $warehouseRepository->find($warehouseId) : null;

        if (null !== $preselectedWarehouse) {
            $product->setWarehouse($preselectedWarehouse);
        }

        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($product);
            $entityManager->flush();

            // Системное сообщение об успехе (показывается на следующей странице)
            $this->addFlash(
                'success',
                sprintf(
                    'Товар «%s» добавлен на склад «%s».',
                    $product->getName(),
                    $product->getWarehouse()?->getName() ?? '—'
                )
            );

            return $this->redirectToRoute('app_product_index');
        }

        // Форма отправлена, но есть ошибки валидации
        if ($form->isSubmitted()) {
            $this->addFlash('error', 'Товар не добавлен: исправьте ошибки в форме.');
        }

        return $this->render('products/new.html.twig', [
            'form' => $form,
            'hasWarehouses' => null !== $warehouseRepository->findOneBy([]),
            'preselectedWarehouse' => $preselectedWarehouse,
        ]);
    }
}
