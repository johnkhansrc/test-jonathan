<?php

namespace App\_Shared\Application\Command;

interface CommandBusInterface
{

    public function execute(CommandInterface $command): mixed;
}