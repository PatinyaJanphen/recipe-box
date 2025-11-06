<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Recipe;
use App\Entity\user;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RecipeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var User $currentUser */
        $currentUser = $options['user'];

        $builder
            ->add('titleRecipe')
            ->add('description')
            ->add('ingredients')
            ->add('instructions')
            ->add('cookingTime')
            ->add('public')
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'titleCategory',
                'placeholder' => 'Select a Category',

                'query_builder' => function (EntityRepository $er) use ($currentUser): QueryBuilder {
                    return $er->createQueryBuilder('c')
                        ->where('c.author = :user')
                        ->setParameter('user', $currentUser)
                        ->orderBy('c.titleCategory', 'ASC');
                },
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Recipe::class,
            'user' => null,
        ]);

        $resolver->setRequired('user');
        $resolver->setAllowedTypes('user', [User::class, 'null']);
    }
}
