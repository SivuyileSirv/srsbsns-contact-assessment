<?php

declare(strict_types=1);

namespace App\Application\Contact\DTO;

use App\Domain\Contact\Enum\ContactSource;

final class CreateContactRequest
{
  public function __construct(
    public ?string $name = null,
    public ?string $email = null,
    public ?string $phone = null,
    public ?string $message = null,
    public ContactSource $source = ContactSource::Website,
  ) {
  }
}