<?php

namespace App\Form;

use App\Entity\Processo;
use App\Entity\Serventia;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProcessoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('numero')
            ->add('classe')
            ->add('dataDistribuicao', null, [
                'widget' => 'single_text'
            ])
            ->add('situacao')
            ->add('serventia', EntityType::class, [
                'class' => Serventia::class,
                'choice_label' => 'nome',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Processo::class,
        ]);
    }
}
