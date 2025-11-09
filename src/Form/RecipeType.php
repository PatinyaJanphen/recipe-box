<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Recipe;
use App\Entity\user;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class RecipeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var User $currentUser */
        $currentUser = $options['user']; // อย่าลืมรับ options 'user' มาจาก Controller นะครับ

        $builder
            ->add('titleRecipe', TextType::class, [
                'label' => 'ชื่อเมนู',
                'attr' => [
                    'placeholder' => 'เช่น ผัดกะเพราหมูสับ',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'กรุณาระบุชื่อเมนู']),
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'คำอธิบายสั้นๆ',
                'required' => false,
                'attr' => [
                    'placeholder' => 'อธิบายเกี่ยวกับเมนูนี้สักเล็กน้อย...',
                    'rows' => 3,
                ],
            ])
            ->add('category', EntityType::class, [
                'label' => 'หมวดหมู่',
                'class' => Category::class,
                'choice_label' => 'titleCategory',
                'placeholder' => '-- เลือกหมวดหมู่ --',
                'query_builder' => function (EntityRepository $er) use ($currentUser): QueryBuilder {
                    return $er->createQueryBuilder('c')
                        ->where('c.author = :user')
                        ->setParameter('user', $currentUser)
                        ->orderBy('c.titleCategory', 'ASC');
                },
                'required' => false,
            ])
            ->add('cookingTime', IntegerType::class, [
                'label' => 'เวลาปรุง (นาที)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'เช่น 30',
                    'min' => 0,
                ],
            ])
            ->add('ingredients', TextareaType::class, [
                'label' => 'วัตถุดิบ / ส่วนผสม',
                'help' => 'ใส่ส่วนผสมทีละบรรทัด',
                'attr' => [
                    'rows' => 10,
                    'placeholder' => "- หมูสับ 200 กรัม\n- ใบกะเพรา 1 กำมือ\n- พริกขี้หนู 5 เม็ด",
                ],
            ])
            ->add('instructions', TextareaType::class, [
                'label' => 'วิธีทำ',
                'help' => 'อธิบายขั้นตอนการทำทีละข้อ',
                'attr' => [
                    'rows' => 10,
                    'placeholder' => "1. ตั้งกระทะใส่น้ำมัน...\n2. ใส่พริกกระเทียมลงไปผัด...\n3. ...",
                ],
            ])
            ->add('public', CheckboxType::class, [
                'label' => 'เผยแพร่สู่สาธารณะ',
                'help' => 'หากติ๊ก คนอื่นจะสามารถเห็นสูตรนี้ได้',
                'required' => false,
                'attr' => ['class' => 'form-check-input'],
                'label_attr' => ['class' => 'form-check-label'],
            ])
            ->add('image', FileType::class, [
                'label' => 'รูปเมนูอาหาร',
                'mapped' => false, // ไม่ map auto ไป entity เพราะจะจัดการใน controller 
                'required' => false,
                'help' => 'อัพโหลดได้เฉพาะ jpg, png, max 2MB',
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                        ],
                        'mimeTypesMessage' => 'อัพโหลดได้เฉพาะไฟล์ jpg, png เท่านั้น',
                    ])
                ],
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
