<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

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
            ->add('categorie', EntityType::class, ['class' => Categorie::class, 'choice_label' => 'libelle'])
            ->add('imageFile', FileType::class, [
                'label' => 'Photo du matériel',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File(
                        maxSize: '4M',
                        maxSizeMessage: 'La photo ne doit pas dépasser 4 Mo.',
                    ),
                    new Callback(static function (mixed $value, ExecutionContextInterface $context): void {
                        if (!$value instanceof UploadedFile) {
                            return;
                        }
                        $info = @getimagesize($value->getPathname());
                        $allowed = [\IMAGETYPE_JPEG, \IMAGETYPE_PNG, \IMAGETYPE_WEBP];
                        if ($info === false || !\in_array($info[2], $allowed, true)) {
                            $context->buildViolation('Veuillez sélectionner une image valide au format JPG, PNG ou WebP.')
                                ->addViolation();
                        }
                    }),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Materiel::class]);
    }
}