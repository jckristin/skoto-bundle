<?php
namespace Intelloctet\FivManageBundle\Form;

use Intelloctet\FivManageBundle\Entity\Member;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MemberType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $inputClass = 'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-gray-700';

        $builder
            ->add('firstname', TextType::class, ['attr' => ['class' => $inputClass]])
            ->add('lastname', TextType::class, ['attr' => ['class' => $inputClass]])
            ->add('nickname', TextType::class, ['attr' => ['class' => $inputClass]])
            ->add('gender', ChoiceType::class, [
                'choices' => ['Homme' => 'M', 'Femme' => 'F'],
                'attr' => ['class' => $inputClass]
            ])
            ->add('birthdate', DateType::class, [
                'widget' => 'single_text',
                'attr' => ['class' => $inputClass]
            ])
            ->add('fathername', TextType::class, ['attr' => ['class' => $inputClass]])
            ->add('mothername', TextType::class, ['attr' => ['class' => $inputClass]])
            ->add('email', EmailType::class, ['attr' => ['class' => $inputClass]])
            ->add('phone', TextType::class, ['attr' => ['class' => $inputClass]])
            ->add('address', TextType::class, ['attr' => ['class' => $inputClass]])
            ->add('role', TextType::class, ['attr' => ['class' => $inputClass]])
            ->add('status', ChoiceType::class, [
                'choices' => ['Actif' => 'actif', 'Inactif' => 'inactif'],
                'attr' => ['class' => $inputClass]
            ])
            ->add('avatarUrl', TextType::class, [
                'required' => false,
                'attr' => ['class' => $inputClass]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Member::class,
        ]);
    }
}