<?php

namespace App\Form;

use App\Entity\Parte;
use App\Entity\Pessoa;
use App\Entity\Processo;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ParteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('polo')
            ->add('processo', EntityType::class, [
                'class' => Processo::class,
                'choice_label' => 'numero',
            ])
            ->add('pessoa', EntityType::class, [
                'class' => Pessoa::class,
                'choice_label' => 'nome',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Parte::class,
        ]);
    }
}
