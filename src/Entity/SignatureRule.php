<?php

namespace App\Entity;

use App\Repository\SignatureRuleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SignatureRuleRepository::class)]
final class SignatureRule extends AbstractRule
{
    #[ORM\Column(options: ['default' => false])]
    private bool $optional = false;

    public function getSignatureConfig(): ?SignatureConfig
    {
        $config = $this->getConfig();

        return $config instanceof SignatureConfig ? $config : null;
    }

    public function setSignatureConfig(?SignatureConfig $signatureConfig): static
    {
        return $this->setConfig($signatureConfig);
    }

    public function setConfig(?AbstractRuleConfig $config): static
    {
        if ($config !== null && !$config instanceof SignatureConfig) {
            throw new \InvalidArgumentException('A signature rule can only be attached to a signature config.');
        }

        return parent::setConfig($config);
    }

    public function isOptional(): bool
    {
        return $this->optional;
    }

    public function setOptional(bool $optional): static
    {
        $this->optional = $optional;

        return $this;
    }
}
