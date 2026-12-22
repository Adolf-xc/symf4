<?php

namespace App\Controller;

use App\Entity\Warehouse;
use App\Form\WarehouseType;
use App\Repository\WarehouseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Интерфейсы для складов: список с количеством товаров и создание склада.
 */
#[Route('/warehouses')]
class WarehouseController extends AbstractController
{
    /**
     * Список всех складов с количеством товаров на каждом.
     */
    #[Route('', name: 'app_warehouse_index', methods: ['GET'])]
    public function index(WarehouseRepository $warehouseRepository): Response
    {
        return $this->render('warehouses/index.html.twig', [
            'warehouses' => $warehouseRepository->findAllWithProductCount(),
        ]);
    }

    /**
     * Создание нового склада.
     */
    #[Route('/new', name: 'app_warehouse_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $warehouse = new Warehouse();

        $form = $this->createForm(WarehouseType::class, $warehouse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($warehouse);
            $entityManager->flush();

            $this->addFlash('success', sprintf('Склад «%s» успешно добавлен.', $warehouse->getName()));

            return $this->redirectToRoute('app_warehouse_index');
        }

        if ($form->isSubmitted()) {
            $this->addFlash('error', 'Склад не добавлен: исправьте ошибки в форме.');
        }

        return $this->render('warehouses/new.html.twig', [
            'form' => $form,
        ]);
    }
}
