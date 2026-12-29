<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MaterielType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('reference', TextType::class, ['label' => 'Référence'])
            ->add('nom', TextType::class)
            ->add('description', TextareaType::class, ['required' => false])
            ->add('dateAchat', DateType::class, ['widget' => 'single_text', 'input' => 'datetime_immutable', 'required' => false])
            ->add('valeur', NumberType::class)
            ->add('etat', ChoiceType::class, ['label' => 'État', 'choices' => [
                'En service' => 'en_service',
                'En réparation' => 'en_reparation',
                'Hors service' => 'hors_service',
            ]])
            ->add('categorie', EntityType::class, ['class' => Categorie::class, 'choice_label' => 'libelle']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Materiel::class]);
    }
}