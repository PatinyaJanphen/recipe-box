<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\user;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class CategoryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titleCategory', TextType::class, [
                'label' => 'ชื่อหมวดหมู่',
                'attr' => [
                    'placeholder' => 'เช่น ผัดกะเพรา',
                    'class' => 'form-control-lg',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'กรุณาระบุชื่อหมวดหมู่']),
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'คำอธิบายสั้นๆ',
                'required' => false,
                'attr' => [
                    'placeholder' => 'อธิบายเกี่ยวกับหมวดหมู่นี้สักเล็กน้อย...',
                    'rows' => 3,
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Category::class,
        ]);
    }
}
