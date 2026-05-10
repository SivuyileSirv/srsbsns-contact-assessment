<?php

declare(strict_types=1);

namespace App\Application\Contact\Service;

use App\Application\Contact\DTO\CreateContactRequest;
use App\Domain\Contact\Entity\Contact;
use Doctrine\ORM\EntityManagerInterface;

final readonly class CreateContactService
{
  public function __construct(
    private EntityManagerInterface $entityManager,
  ) {
  }

  public function create(CreateContactRequest $request): Contact
  {
    $contact = new Contact();

    $contact
      ->setName($request->name)
      ->setEmail($request->email)
      ->setPhone($request->phone)
      ->setMessage($request->message)
      ->setSource($request->source);

    $this->entityManager->persist($contact);
    $this->entityManager->flush();

    return $contact;
  }
}