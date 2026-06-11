<?php

namespace App\DocumentAutomation\Presentation\Form;

use App\DocumentAutomation\Presentation\Input\StaplingRuleDTO;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StaplingRuleType extends AbstractRuleType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => StaplingRuleDTO::class,
        ]);
    }
}