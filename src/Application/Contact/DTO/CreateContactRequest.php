<?php

declare(strict_types=1);

namespace App\Application\Contact\DTO;

use App\Domain\Contact\Enum\ContactSource;

final readonly class CreateContactRequest
{
  public function __construct(
    public string $name,
    public string $email,
    public string $phone,
    public string $message,
    public ContactSource $source,
  ) {
  }
}