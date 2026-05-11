<?php

declare(strict_types=1);

namespace App\Presentation\Contact\Controller;

use App\Domain\Contact\Repository\ContactRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminContactController extends AbstractController
{
  #[Route(
    '/admin/contacts',
    name: 'app_admin_contacts',
    methods: ['GET'],
  )]
  public function __invoke(
    ContactRepository $contactRepository,
  ): Response {
    return $this->render('contact/admin.html.twig', [
      'contacts' => $contactRepository->findLatest(),
    ]);
  }
}