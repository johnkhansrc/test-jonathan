<?php

namespace App\_Shared\Infrastructure\Persistence\Repository;

/**
 * @template TKey of array-key
 * @template TEntity of object
 */
abstract class InMemoryRepository
{
    /**
     * @var array<TKey, TEntity>
     */
    protected array $entities = [];

    /**
     * @return TKey
     */
    abstract protected function getId(object $entity): int|string;

    /**
     * @param TEntity $entity
     */
    protected function save(object $entity): void
    {
        $this->entities[$this->getId($entity)] = $entity;
    }

    /**
     * @param TKey $id
     *
     * @return TEntity|null
     */
    protected function find(int|string $id): ?object
    {
        return $this->entities[$id] ?? null;
    }

    /**
     * @param TKey $id
     */
    protected function remove(int|string $id): void
    {
        unset($this->entities[$id]);
    }

    /**
     * @return list<TEntity>
     */
    protected function findAll(): array
    {
        return array_values($this->entities);
    }

    /**
     * @param non-negative-int $limit
     * @param non-negative-int $offset
     *
     * @return list<TEntity>
     */
    protected function findByPagination(int $limit = 100, int $offset = 0): array
    {
        return array_slice($this->findAll(), $offset, $limit);
    }

    protected function clear(): void
    {
        $this->entities = [];
    }
}