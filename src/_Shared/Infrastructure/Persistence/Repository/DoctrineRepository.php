<?php

namespace App\_Shared\Infrastructure\Persistence\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;

/**
 * @template TEntity of object
 */
abstract class DoctrineRepository
{
    public function __construct(
        protected readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @return class-string<TEntity>
     */
    abstract protected function getEntityClass(): string;

    /**
     * @param TEntity $entity
     */
    protected function save(object $entity, bool $flush = true): void
    {
        $this->entityManager->persist($entity);

        if ($flush) {
            $this->entityManager->flush();
        }
    }

    /**
     * @param TEntity $entity
     */
    protected function remove(object $entity, bool $flush = true): void
    {
        $this->entityManager->remove($entity);

        if ($flush) {
            $this->entityManager->flush();
        }
    }

    protected function flush(): void
    {
        $this->entityManager->flush();
    }

    protected function clear(): void
    {
        $this->entityManager->clear();
    }

    /**
     * @return TEntity|null
     */
    protected function find(int|string $id): ?object
    {
        return $this->repository()->find($id);
    }

    /**
     * @return list<TEntity>
     */
    protected function findAll(): array
    {
        return $this->repository()->findAll();
    }

    /**
     * @param array<string, mixed> $criteria
     * @param array<string, 'ASC'|'asc'|'DESC'|'desc'>|null $orderBy
     *
     * @return list<TEntity>
     */
    protected function findBy(array $criteria, ?array $orderBy = null, ?int $limit = null, ?int $offset = null): array
    {
        return $this->repository()->findBy($criteria, $orderBy, $limit, $offset);
    }

    /**
     * @param array<string, mixed> $criteria
     *
     * @return TEntity|null
     */
    protected function findOneBy(array $criteria): ?object
    {
        return $this->repository()->findOneBy($criteria);
    }

    /**
     * @param non-negative-int $limit
     * @param non-negative-int $offset
     *
     * @return list<TEntity>
     */
    protected function findByPagination(int $limit = 100, int $offset = 0): array
    {
        return $this->repository()->findBy([], null, $limit, $offset);
    }

    /**
     * @return EntityRepository<TEntity>
     */
    protected function repository(): EntityRepository
    {
        return $this->entityManager->getRepository($this->getEntityClass());
    }
}