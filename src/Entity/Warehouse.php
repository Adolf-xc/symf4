<?php

namespace App\Entity;

use App\Repository\WarehouseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Склад — место хранения товаров.
 *
 * Один склад может хранить много товаров (связь OneToMany),
 * а каждый товар привязан ровно к одному складу (ManyToOne на стороне Product).
 */
#[ORM\Entity(repositoryClass: WarehouseRepository::class)]
#[UniqueEntity(fields: ['name'], message: 'Склад с таким названием уже существует.')]
class Warehouse
{
    // Первичный ключ, генерируется базой данных автоматически
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Название склада — обязательное и уникальное
    #[ORM\Column(length: 150, unique: true)]
    #[Assert\NotBlank(message: 'Укажите название склада.')]
    #[Assert\Length(
        min: 2,
        max: 150,
        minMessage: 'Название склада должно содержать минимум {{ limit }} символа.',
        maxMessage: 'Название склада не может быть длиннее {{ limit }} символов.'
    )]
    private string $name = '';

    // Адрес склада — обязательное поле
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Укажите адрес склада.')]
    #[Assert\Length(
        min: 5,
        max: 255,
        minMessage: 'Адрес должен содержать минимум {{ limit }} символов.',
        maxMessage: 'Адрес не может быть длиннее {{ limit }} символов.'
    )]
    private string $address = '';

    // Обратная сторона связи: все товары, которые хранятся на складе
    /** @var Collection<int, Product> */
    #[ORM\OneToMany(targetEntity: Product::class, mappedBy: 'warehouse')]
    private Collection $products;

    public function __construct()
    {
        $this->products = new ArrayCollection();
    }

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

    public function getAddress(): string
    {
        return $this->address;
    }

    public function setAddress(?string $address): static
    {
        $this->address = (string) $address;

        return $this;
    }

    /**
     * @return Collection<int, Product>
     */
    public function getProducts(): Collection
    {
        return $this->products;
    }

    public function addProduct(Product $product): static
    {
        if (!$this->products->contains($product)) {
            $this->products->add($product);
            $product->setWarehouse($this);
        }

        return $this;
    }

    public function removeProduct(Product $product): static
    {
        if ($this->products->removeElement($product)) {
            // Если товар всё ещё ссылается на этот склад — отвязываем
            if ($product->getWarehouse() === $this) {
                $product->setWarehouse(null);
            }
        }

        return $this;
    }

    // Удобное представление для выпадающих списков и сообщений
    public function __toString(): string
    {
        return $this->name;
    }
}
