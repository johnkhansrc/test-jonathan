<?php

namespace App\Entity;

use App\Repository\StaplingRuleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StaplingRuleRepository::class)]
final class StaplingRule extends AbstractRule
{
    public function getStaplingConfig(): ?StaplingConfig
    {
        $config = $this->getConfig();

        return $config instanceof StaplingConfig ? $config : null;
    }

    public function setStaplingConfig(?StaplingConfig $staplingConfig): static
    {
        return $this->setConfig($staplingConfig);
    }

    public function setConfig(?AbstractRuleConfig $config): static
    {
        if ($config !== null && !$config instanceof StaplingConfig) {
            throw new \InvalidArgumentException('A stapling rule can only be attached to a stapling config.');
        }

        return parent::setConfig($config);
    }
}
