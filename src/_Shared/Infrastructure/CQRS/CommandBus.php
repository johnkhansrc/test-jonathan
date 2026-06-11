<?php

/*
 * This file is part of the Emprunte Mon Toutou - API package.
 *
 * (c) Emprunte Mon Toutou <tech@empruntemontoutou.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\_Shared\Infrastructure\CQRS;

use App\_Shared\Application\Command\CommandBusInterface;
use App\_Shared\Application\Command\CommandInterface;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

class CommandBus implements CommandBusInterface
{
    use HandleTrait;

    public function __construct(MessageBusInterface $commandBus)
    {
        $this->messageBus = $commandBus;
    }

    public function execute(CommandInterface $command): mixed
    {
        return $this->handle($command);
    }
}
