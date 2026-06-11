<?php

namespace App\DocumentAutomation\Infrastructure\Persistence\Schemat;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
final class StaplingRule extends AbstractRule
{
    public function __construct(int $id)
    {
        parent::__construct($id);
    }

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
