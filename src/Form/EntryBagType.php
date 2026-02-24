<?php

namespace App\Form;

use App\Entity\Account;
use App\Entity\Depositor;
use App\Entity\EntryBag;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class EntryBagType extends AbstractType
{
    
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $selectedAccountId = $options['selected_account_id'];

        $builder
            // TODO automatically fill this from connecter user and selected account
            ->add('account', EntityType::class, [
                'label' => 'Compte',
                'class' => Account::class,
                'required' => true,
                'query_builder' => function (EntityRepository $er) use ($selectedAccountId) {
                    return $er->createQueryBuilder('a')
                              ->where('a.id = :id')
                              ->setParameter('id', $selectedAccountId);
                },
                'label_attr' => ['class' => 'form-label'],
                'attr' => ['class' => 'form-control', 'readonly' => true]
            ])
            ->add('sendor', EntityType::class, [
                'label' => 'Expéditeur',
                'class' => Depositor::class,
                'required' => true,
                'choice_label' => 'depositorName',
                'choice_value' => 'depositorCode',
                'label_attr' => [
                    'class' => 'form-label',
                ],
                'attr' => [
                    'class' => 'form-control',
                ],
                'placeholder' => '',
            ])
            ->add('depositor', EntityType::class, [
                'label' => 'Déposant',
                'class' => Depositor::class,
                'required' => true,
                'choice_label' => 'depositorName',
                'choice_value' => 'depositorCode',
                'label_attr' => [
                    'class' => 'form-label',
                ],
                'attr' => [
                    'class' => 'form-control',
                ],
                'placeholder' => '',
            ])
            ->add('lotNumber', TextType::class, [
                'label' => 'Numéro de lot',
                'required' => true,
                'label_attr' => [
                    'class' => 'form-label',
                ],
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('receiptDate', DateTimeType::class, [
                'label' => 'Date de réception',
                'label_attr' => [
                    'class' => 'form-label',
                ],
                'attr' => [
                    'class' => 'form-control',
                    'readonly' => true
                ],
                'format' => 'dd-MM-yyyy HH:mm:ss',
                'data' => new \DateTime(),
                'widget' => 'single_text',
                'html5' => false,
            ])
            ->add('value', CheckboxType::class, [
                'label' => 'Valeur',
                'required' => false,
                'label_attr' => [
                    'class' => 'custom-control-label',
                    'for' => 'customCheck'
                ],
                'attr' => [
                    'class' => 'custom-control-input',
                    'id' => 'customCheck'
                ],
            ])

            
            
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EntryBag::class,
            'selected_account_id' => null,
        ]);
    }
}
