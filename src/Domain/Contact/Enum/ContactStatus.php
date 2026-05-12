<?php

declare(strict_types=1);

namespace App\Domain\Contact\Enum;

enum ContactStatus: string
{
  case New = 'new';
  case InProgress = 'in_progress';
  case Resolved = 'resolved';
  case Archived = 'archived';

  public function label(): string
  {
    return match ($this) {
      self::New => 'New',
      self::InProgress => 'In Progress',
      self::Resolved => 'Resolved',
      self::Archived => 'Archived',
    };
  }
}