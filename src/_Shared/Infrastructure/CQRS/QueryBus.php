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

use App\_Shared\Application\Query\QueryBusInterface;
use App\_Shared\Application\Query\QueryInterface;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

class QueryBus implements QueryBusInterface
{
    use HandleTrait;

    public function __construct(MessageBusInterface $queryBus)
    {
        $this->messageBus = $queryBus;
    }

    public function execute(QueryInterface $query): mixed
    {
        return $this->handle($query);
    }
}
