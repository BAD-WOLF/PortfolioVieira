<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Voo;
use App\Enum\SituacaoVoo;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/** @extends AbstractType<Voo> */
final class VooType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('numero', TextType::class, ['label' => 'Número', 'attr' => ['placeholder' => 'VT101']])
            ->add('origem', TextType::class)
            ->add('destino', TextType::class)
            ->add('partida', DateTimeType::class, ['widget' => 'single_text', 'input' => 'datetime_immutable'])
            ->add('situacao', EnumType::class, [
                'class' => SituacaoVoo::class,
                'label' => 'Situação',
                'choice_label' => static fn (SituacaoVoo $situacao): string => $situacao->rotulo(),
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Voo::class]);
    }
}
