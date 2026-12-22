<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Товар — единица хранения на складе.
 *
 * Поля: название, описание, цена и вес. Связь: склад (ManyToOne) —
 * один товар может находиться только на одном конкретном складе.
 */
#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    // Первичный ключ
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Название товара
    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Укажите название товара.')]
    #[Assert\Length(
        min: 2,
        max: 150,
        minMessage: 'Название товара должно содержать минимум {{ limit }} символа.',
        maxMessage: 'Название товара не может быть длиннее {{ limit }} символов.'
    )]
    private string $name = '';

    // Описание товара
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Добавьте описание товара.')]
    #[Assert\Length(
        min: 10,
        max: 3000,
        minMessage: 'Описание должно содержать минимум {{ limit }} символов.',
        maxMessage: 'Описание не может быть длиннее {{ limit }} символов.'
    )]
    private string $description = '';

    // Цена товара в рублях
    #[ORM\Column]
    #[Assert\NotNull(message: 'Укажите цену товара.')]
    #[Assert\Range(
        min: 0.01,
        max: 100000000,
        notInRangeMessage: 'Цена должна быть от {{ min }} до {{ max }} руб.'
    )]
    private ?float $price = null;

    // Вес товара в килограммах
    #[ORM\Column]
    #[Assert\NotNull(message: 'Укажите вес товара.')]
    #[Assert\Range(
        min: 0.001,
        max: 100000,
        notInRangeMessage: 'Вес должен быть от {{ min }} до {{ max }} кг.'
    )]
    private ?float $weight = null;

    // Склад, на котором хранится товар — связь «многие к одному»
    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    #[Assert\NotNull(message: 'Выберите склад для товара.')]
    private ?Warehouse $warehouse = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        // Пустое поле формы приходит как null — приводим к строке, её проверит Assert\NotBlank
        $this->name = (string) $name;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = (string) $description;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getWeight(): ?float
    {
        return $this->weight;
    }

    public function setWeight(?float $weight): static
    {
        $this->weight = $weight;

        return $this;
    }

    public function getWarehouse(): ?Warehouse
    {
        return $this->warehouse;
    }

    public function setWarehouse(?Warehouse $warehouse): static
    {
        $this->warehouse = $warehouse;

        return $this;
    }

    public function __toString(): string
    {
        return $this->name;
    }
}
