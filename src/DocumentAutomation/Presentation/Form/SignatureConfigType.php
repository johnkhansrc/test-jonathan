<?php

namespace App\DocumentAutomation\Presentation\Form;

use App\DocumentAutomation\Presentation\Input\SignatureConfigDTO;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SignatureConfigType extends AbstractRuleConfigType
{
    protected function getRuleEntryType(): string
    {
        return SignatureRuleType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SignatureConfigDTO::class,
        ]);
    }
}