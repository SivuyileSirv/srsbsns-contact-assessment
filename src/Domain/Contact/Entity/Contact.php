<?php

declare(strict_types=1);

namespace App\Domain\Contact\Entity;

use App\Domain\Contact\Enum\ContactSource;
use App\Domain\Contact\Enum\ContactStatus;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: \App\Domain\Contact\Repository\ContactRepository::class)]
#[ORM\Table(name: 'contacts')]
class Contact
{
  #[ORM\Id]
  #[ORM\GeneratedValue]
  #[ORM\Column]
  private ?int $id = null;

  #[Assert\NotBlank]
  #[Assert\Length(
    min: 2,
    max: 100
  )]
  #[ORM\Column(length: 100)]
  private string $name;

  #[Assert\NotBlank]
  #[Assert\Email]
  #[ORM\Column(length: 180)]
  private string $email;

  #[Assert\NotBlank]
  #[Assert\Length(
    min: 10,
    max: 20
  )]
  #[ORM\Column(length: 20)]
  private string $phone;

  #[Assert\NotBlank]
  #[Assert\Length(
    min: 10,
    max: 1000
  )]
  #[ORM\Column(type: 'text')]
  private string $message;

  #[ORM\Column(enumType: ContactStatus::class)]
  private ContactStatus $status;

  #[ORM\Column(enumType: ContactSource::class)]
  private ContactSource $source;

  #[ORM\Column]
  private DateTimeImmutable $createdAt;

  public function __construct()
  {
    $this->status = ContactStatus::New;
    $this->source = ContactSource::Website;
    $this->createdAt = new DateTimeImmutable();
  }

  public function getId(): ?int
  {
    return $this->id;
  }

  public function getName(): string
  {
    return $this->name;
  }

  public function setName(string $name): self
  {
    $this->name = trim($name);

    return $this;
  }

  public function getEmail(): string
  {
    return $this->email;
  }

  public function setEmail(string $email): self
  {
    $this->email = strtolower(trim($email));

    return $this;
  }

  public function getPhone(): string
  {
    return $this->phone;
  }

  public function setPhone(string $phone): self
  {
    $this->phone = trim($phone);

    return $this;
  }

  public function getMessage(): string
  {
    return $this->message;
  }

  public function setMessage(string $message): self
  {
    $this->message = trim($message);

    return $this;
  }

  public function getStatus(): ContactStatus
  {
    return $this->status;
  }

  public function setStatus(ContactStatus $status): self
  {
    $this->status = $status;

    return $this;
  }

  public function getSource(): ContactSource
  {
    return $this->source;
  }

  public function setSource(ContactSource $source): self
  {
    $this->source = $source;

    return $this;
  }

  public function getCreatedAt(): DateTimeImmutable
  {
    return $this->createdAt;
  }
}