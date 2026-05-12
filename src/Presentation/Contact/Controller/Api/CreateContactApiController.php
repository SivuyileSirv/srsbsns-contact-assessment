<?php

declare(strict_types=1);

namespace App\Presentation\Contact\Controller\Api;

use App\Application\Contact\DTO\CreateContactRequest;
use App\Application\Contact\Service\CreateContactService;
use App\Domain\Contact\Enum\ContactSource;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

final class CreateContactApiController extends AbstractController
{
  #[Route(
    '/api/contacts',
    name: 'app_api_contact_create',
    methods: ['POST'],
  )]
  public function __invoke(
    Request $request,
    CreateContactService $createContactService,
  ): JsonResponse {
    try {
      $payload = json_decode(
        $request->getContent(),
        true,
        512,
        JSON_THROW_ON_ERROR,
      );
    } catch (Throwable) {
      return $this->json([
        'error' => 'Invalid JSON payload.',
      ], JsonResponse::HTTP_BAD_REQUEST);
    }

    $contact = $createContactService->create(
      new CreateContactRequest(
        name: (string) ($payload['name'] ?? ''),
        email: (string) ($payload['email'] ?? ''),
        phone: (string) ($payload['phone'] ?? ''),
        message: (string) ($payload['message'] ?? ''),
        source: ContactSource::Api,
      ),
    );

    return $this->json([
      'id' => $contact->getId(),
      'status' => $contact->getStatus()->value,
      'source' => $contact->getSource()->value,
      'message' => 'Contact created successfully.',
    ], JsonResponse::HTTP_CREATED);
  }
}