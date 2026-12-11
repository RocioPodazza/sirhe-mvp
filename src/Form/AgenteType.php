<?php

namespace App\Form;

use App\Entity\Agente;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AgenteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('cuil')
            ->add('dni')
            ->add('nombreCompleto')
            ->add('legajo')
            ->add('area', ChoiceType::class, ['choices' => Agente::AREAS])
            ->add('observaciones')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Agente::class,
        ]);
    }
}
