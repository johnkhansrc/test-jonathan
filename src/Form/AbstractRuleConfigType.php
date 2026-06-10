<?php

namespace App\Form;

use App\Entity\AbstractRuleConfig;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

abstract class AbstractRuleConfigType extends AbstractType
{
    abstract protected function getRuleEntryType(): string;

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class)
            ->add('slug', TextType::class)
            ->add('rules', CollectionType::class, [
                'entry_type' => $this->getRuleEntryType(),
                'entry_options' => [
                    'label' => false,
                    'attr' => [
                        'data-form-collection-target' => 'rule',
                    ],
                ],
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
            ])
        ;
    }
}