<?php

namespace App\_Shared\Application\Query;

interface QueryBusInterface
{

    public function execute(QueryInterface $query): mixed;
}