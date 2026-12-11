<?php

namespace App\Form;

use App\Entity\Agente;
use App\Entity\Post;
use App\Enum\EstadoCaso;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PostType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('agente', EntityType::class, ['class' => Agente::class,'choice_label' => function (Agente $agente): string 
                { return sprintf('%s (Legajo: %s - CUIL: %s)', $agente->getNombreCompleto(), $agente->getLegajo(), $agente->getCuil());},
                'placeholder' => 'Seleccioná un agente...', 'label' => 'Agente'])
            ->add('estado', EnumType::class, ['class' => EstadoCaso::class, 'choice_label' => fn (EstadoCaso $estado) => $estado->value, 'label' => 'Nuevo estado del caso', 'empty_data' => EstadoCaso::ABIERTO->value])
            ->add('title')
            ->add('type', ChoiceType::class, ['choices' => Post::TYPES])
            ->add('description')
            ->add('file', FileType::class, ['label' => 'photo', 'required' => false])
            ->add('submit', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Post::class,
        ]);
    }
}