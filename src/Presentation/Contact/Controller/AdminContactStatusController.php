<?php

declare(strict_types=1);

namespace App\Presentation\Contact\Controller;

use App\Domain\Contact\Entity\Contact;
use App\Domain\Contact\Enum\ContactStatus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class AdminContactStatusController extends AbstractController
{
  #[Route(
    '/admin/contacts/{id}/status',
    name: 'app_admin_contact_status_update',
    methods: ['POST'],
  )]
  public function __invoke(
    Contact $contact,
    Request $request,
    EntityManagerInterface $entityManager,
  ): RedirectResponse {
    $submittedToken = $request->request->get('_token');

    if (
      !$this->isCsrfTokenValid(
        'update_status_' . $contact->getId(),
        (string) $submittedToken,
      )
    ) {
      throw $this->createAccessDeniedException(
        'Invalid CSRF token.',
      );
    }

    $status = $request->request->get('status');

    $contactStatus = ContactStatus::tryFrom((string) $status);

    if (!$contactStatus instanceof ContactStatus) {
      throw $this->createNotFoundException(
        'Invalid contact status.',
      );
    }

    $contact->setStatus($contactStatus);

    $entityManager->flush();

    $this->addFlash(
      'success',
      sprintf(
        'Contact status updated to "%s".',
        $contactStatus->label(),
      ),
    );

    return $this->redirectToRoute(
      'app_admin_contact_show',
      [
        'id' => $contact->getId(),
      ],
    );
  }
}