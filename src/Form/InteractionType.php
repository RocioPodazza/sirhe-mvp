<?php

namespace App\Form;

use App\Entity\Interaction;
use App\Enum\EstadoCaso;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InteractionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titulo', TextType::class, ['label' => 'Título de la entrada'])
            ->add('estado', EnumType::class, ['class' => EstadoCaso::class, 'choice_label' => fn (EstadoCaso $estado) => $estado->value, 'label' => 'Actualizar estado del caso'])
            ->add('comment', TextareaType::class, ['label' => 'Descripción del avance'])
            ->add('archivo', FileType::class, ['label' => 'Adjuntar archivo (opcional)', 'mapped' => false, 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Interaction::class]);
    }
}
