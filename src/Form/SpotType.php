<?php

namespace App\Form;

use App\Entity\Spot;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class SpotType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du spot',
                'attr' => [
                    'placeholder' => 'Lac du Der, Étang de la Forge...',
                ],
            ])
            // Une liste de choix plutôt qu'un champ libre, pour éviter les fautes de frappe
            ->add('typeEau', ChoiceType::class, [
                'label' => "Type de plan d'eau",
                'placeholder' => 'Choisis un type...',
                'choices' => [
                    'Lac' => 'Lac',
                    'Étang' => 'Étang',
                    'Rivière' => 'Rivière',
                    'Canal' => 'Canal',
                    'Mer' => 'Mer',
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Accès, profondeur, poissons présents...',
                ],
            ])
            ->add('photo', FileType::class, [
                'label' => 'Photo du spot (JPG, PNG ou WEBP, 2 Mo max)',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File(
                        maxSize: '2M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Merci d\'envoyer une image JPG, PNG ou WEBP.',
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Spot::class,
        ]);
    }
}
