<?php

declare(strict_types=1);

namespace App\Presentation\Contact\Form;

use App\Application\Contact\DTO\CreateContactRequest;
use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

final class ContactFormType extends AbstractType
{
  public function buildForm(FormBuilderInterface $builder, array $options): void
  {
    $builder
      ->add('name', TextType::class, [
        'label' => 'Full Name',
        'constraints' => [
          new NotBlank(),
          new Length(
            min: 2,
            max: 100,
          ),
        ],
        'attr' => [
          'placeholder' => 'John Doe',
        ],
      ])

      ->add('email', EmailType::class, [
        'label' => 'Email Address',
        'constraints' => [
          new NotBlank(),
        ],
        'attr' => [
          'placeholder' => 'john@example.com',
        ],
      ])

      ->add('phone', TelType::class, [
        'label' => 'Phone Number',
        'constraints' => [
          new NotBlank(),
          new Length(
            min: 10,
            max: 20,
          ),
        ],
        'attr' => [
          'placeholder' => '+27 71 234 5678',
        ],
      ])

      ->add('message', TextareaType::class, [
        'label' => 'Message',
        'constraints' => [
          new NotBlank(),
          new Length(
            min: 10,
            max: 1000,
          ),
        ],
        'attr' => [
          'placeholder' => 'Tell us how we can help you...',
          'rows' => 6,
        ],
      ])

      ->add('captcha', Recaptcha3Type::class, [
        'constraints' => new Recaptcha3(),
        'action_name' => 'contact',
      ]);
  }

  public function configureOptions(OptionsResolver $resolver): void
  {
    $resolver->setDefaults([
      'data_class' => CreateContactRequest::class,
    ]);
  }
}