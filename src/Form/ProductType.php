<?php

namespace App\Form;

use App\Entity\Product;
use App\Entity\Warehouse;
use App\Repository\WarehouseRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Форма добавления товара на склад.
 */
class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Название товара
            ->add('name', TextType::class, [
                'label' => 'Название товара',
                'attr' => [
                    'placeholder' => 'Например: Ноутбук Aurora 14',
                    'maxlength' => 150,
                ],
            ])

            // Склад — выпадающий список существующих складов (связь ManyToOne)
            ->add('warehouse', EntityType::class, [
                'class' => Warehouse::class,
                'label' => 'Склад',
                'choice_label' => static fn (Warehouse $warehouse): string => $warehouse->getName() . ' — ' . $warehouse->getAddress(),
                'placeholder' => '— Выберите склад —',
                'query_builder' => static fn (WarehouseRepository $repository) => $repository
                    ->createQueryBuilder('w')
                    ->orderBy('w.name', 'ASC'),
                'invalid_message' => 'Выбран несуществующий склад.',
            ])

            // Цена в рублях
            ->add('price', NumberType::class, [
                'label' => 'Цена, ₽',
                'input' => 'number',
                'scale' => 2,
                'html5' => true,
                'invalid_message' => 'Введите цену числом.',
                'attr' => [
                    'min' => '0.01',
                    'max' => '100000000',
                    'step' => '0.01',
                    'placeholder' => 'Например: 89990.00',
                ],
                'help' => 'Цена в рублях, до двух знаков после запятой.',
            ])

            // Вес в килограммах
            ->add('weight', NumberType::class, [
                'label' => 'Вес, кг',
                'input' => 'number',
                'scale' => 3,
                'html5' => true,
                'invalid_message' => 'Введите вес числом.',
                'attr' => [
                    'min' => '0.001',
                    'max' => '100000',
                    'step' => '0.001',
                    'placeholder' => 'Например: 1.4',
                ],
                'help' => 'Вес в килограммах, до трёх знаков после запятой.',
            ])

            // Описание товара
            ->add('description', TextareaType::class, [
                'label' => 'Описание',
                'attr' => [
                    'rows' => 5,
                    'placeholder' => 'Характеристики, комплектация, особенности товара...',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
        ]);
    }
}
