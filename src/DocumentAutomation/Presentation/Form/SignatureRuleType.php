<?php

namespace App\DocumentAutomation\Presentation\Form;

use App\DocumentAutomation\Presentation\Input\SignatureRuleDTO;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SignatureRuleType extends AbstractRuleType
{
    /**
     * @param array<string, mixed> $options
     */
    protected function addSpecificFields(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('optional', CheckboxType::class, [
            'required' => false,
            'label' => 'Optional rule',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SignatureRuleDTO::class,
        ]);
    }
}