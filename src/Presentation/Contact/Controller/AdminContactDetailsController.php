<?php

declare(strict_types=1);

namespace App\Presentation\Contact\Controller;

use App\Domain\Contact\Entity\Contact;
use App\Domain\Contact\Repository\ContactRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminContactDetailsController extends AbstractController
{
  #[Route(
    '/admin/contacts/{id}',
    name: 'app_admin_contact_show',
    methods: ['GET'],
  )]
  public function __invoke(
    int $id,
    ContactRepository $contactRepository,
  ): Response {
    $contact = $contactRepository->find($id);

    if (!$contact instanceof Contact) {
      throw $this->createNotFoundException('Contact submission not found.');
    }

    return $this->render('contact/show.html.twig', [
      'contact' => $contact,
    ]);
  }
}