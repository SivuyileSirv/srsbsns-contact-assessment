<?php

declare(strict_types=1);

namespace App\Domain\Contact\Repository;

use App\Domain\Contact\Entity\Contact;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class ContactRepository extends ServiceEntityRepository
{
  public function __construct(ManagerRegistry $registry)
  {
    parent::__construct($registry, Contact::class);
  }

  /**
   * @return Contact[]
   */
  public function findLatest(): array
  {
    return $this->createQueryBuilder('contact')
      ->orderBy('contact.createdAt', 'DESC')
      ->getQuery()
      ->getResult();
  }
}