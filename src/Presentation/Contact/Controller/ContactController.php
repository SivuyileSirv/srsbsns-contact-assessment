<?php

declare(strict_types=1);

namespace App\Presentation\Contact\Controller;

use App\Application\Contact\DTO\CreateContactRequest;
use App\Application\Contact\Service\CreateContactService;
use App\Domain\Contact\Enum\ContactSource;
use App\Presentation\Contact\Form\ContactFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
  #[Route('/', name: 'app_contact_create', methods: ['GET', 'POST'])]
  public function __invoke(
    Request $request,
    CreateContactService $createContactService,
  ): Response {
    $contactRequest = new CreateContactRequest(
      name: '',
      email: '',
      phone: '',
      message: '',
      source: ContactSource::Website,
    );

    $form = $this->createForm(
      ContactFormType::class,
      $contactRequest,
    );

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
      $createContactService->create($contactRequest);

      $this->addFlash(
        'success',
        'Your contact request has been submitted successfully.',
      );

      return $this->redirectToRoute('app_contact_create');
    }

    return $this->render('contact/index.html.twig', [
      'form' => $form,
    ]);
  }
}