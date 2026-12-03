<?php

declare(strict_types=1);

/*
 * This file is part of the Stooa codebase.
 *
 * (c) 2020 - present Runroom SL
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Core\Service;

use Doctrine\ORM\EntityManagerInterface;
use Gedmo\Tree\Entity\Repository\NestedTreeRepository;

class TreePositionHandler implements PositionHandlerInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    #[\Override]
    public function countNextSiblings(object $entity): int
    {
        $repository = $this->getRepository($entity);

        return \count($repository->getNextSiblings($entity));
    }

    #[\Override]
    public function countPrevSiblings(object $entity): int
    {
        $repository = $this->getRepository($entity);

        return \count($repository->getPrevSiblings($entity));
    }

    #[\Override]
    public function move(object $entity, string $movePosition): void
    {
        $repository = $this->getRepository($entity);

        switch ($movePosition) {
            case 'up':
                $repository->moveUp($entity, 1);
                break;
            case 'down':
                $repository->moveDown($entity, 1);
                break;
            case 'top':
                $repository->moveUp($entity, true);
                break;
            case 'bottom':
                $repository->moveDown($entity, true);
                break;
        }
    }

    /** @return NestedTreeRepository<object> */
    private function getRepository(object $entity): NestedTreeRepository
    {
        $repository = $this->entityManager->getRepository($entity::class);

        if (!$repository instanceof NestedTreeRepository) {
            throw new \RuntimeException('Repository must be instance of NestedTreeRepository');
        }

        return $repository;
    }
}
