<?php

namespace App\DocumentAutomation\Presentation\Form;

use App\DocumentAutomation\Presentation\Input\StaplingConfigDTO;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StaplingConfigType extends AbstractRuleConfigType
{
    protected function getRuleEntryType(): string
    {
        return StaplingRuleType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => StaplingConfigDTO::class,
        ]);
    }
}