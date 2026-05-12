<?php

declare(strict_types=1);

namespace App\Application\Contact\Service;

use App\Application\Contact\DTO\CreateContactRequest;
use App\Domain\Contact\Entity\Contact;
use App\Infrastructure\Mail\ContactNotificationMailer;
use Doctrine\ORM\EntityManagerInterface;

final readonly class CreateContactService
{
  public function __construct(
    private EntityManagerInterface $entityManager,
    private ContactNotificationMailer $contactNotificationMailer,
  ) {
  }

  public function create(CreateContactRequest $request): Contact
  {
    $contact = new Contact();

    $contact
      ->setName((string) $request->name)
      ->setEmail((string) $request->email)
      ->setPhone((string) $request->phone)
      ->setMessage((string) $request->message)
      ->setSource($request->source);

    $this->entityManager->persist($contact);
    $this->entityManager->flush();

    $this->contactNotificationMailer->sendUserConfirmation($contact);
    $this->contactNotificationMailer->sendAdminNotification($contact);

    return $contact;
  }
}