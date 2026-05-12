<?php

declare(strict_types=1);

namespace App\Infrastructure\Mail;

use App\Domain\Contact\Entity\Contact;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

final class ContactNotificationMailer
{
  public function __construct(
    private readonly MailerInterface $mailer,
    private readonly string $mailerFrom,
    private readonly string $contactAdminEmail,
  ) {
  }

  public function sendUserConfirmation(Contact $contact): void
  {
    $email = (new TemplatedEmail())
      ->from(
        new Address(
          $this->mailerFrom,
          'SrsBsns Contact Team',
        ),
      )
      ->to(
        new Address(
          $contact->getEmail(),
          $contact->getName(),
        ),
      )
      ->subject('We received your contact request')
      ->htmlTemplate('emails/contact_confirmation.html.twig')
      ->context([
        'contact' => $contact,
      ]);

    $this->mailer->send($email);
  }

  public function sendAdminNotification(Contact $contact): void
  {
    $email = (new TemplatedEmail())
      ->from(
        new Address(
          $this->mailerFrom,
          'SrsBsns Contact System',
        ),
      )
      ->to(
        new Address(
          $this->contactAdminEmail,
          'SrsBsns Admin',
        ),
      )
      ->subject('New contact form submission')
      ->htmlTemplate('emails/contact_admin_notification.html.twig')
      ->context([
        'contact' => $contact,
      ]);

    $this->mailer->send($email);
  }
}