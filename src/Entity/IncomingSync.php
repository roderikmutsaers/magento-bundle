<?php

namespace Roderik\MagentoBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: \Roderik\MagentoBundle\Repository\IncomingSyncRepository::class)]
#[ORM\Table(name: 'roderik_incoming_sync')]
class IncomingSync
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private string $entity;

    #[ORM\Column(length: 20)]
    private string $event;

    #[ORM\Column]
    private int $timestamp;

    #[ORM\Column(type: 'json')]
    private array $data = [];

    #[ORM\Column]
    private \DateTimeImmutable $receivedAt;

    #[ORM\Column(options: ['default' => false])]
    private bool $processed = false;

    public function __construct()
    {
        $this->receivedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getEntity(): string { return $this->entity; }
    public function setEntity(string $entity): self { $this->entity = $entity; return $this; }
    public function getEvent(): string { return $this->event; }
    public function setEvent(string $event): self { $this->event = $event; return $this; }
    public function getTimestamp(): int { return $this->timestamp; }
    public function setTimestamp(int $timestamp): self { $this->timestamp = $timestamp; return $this; }
    public function getData(): array { return $this->data; }
    public function setData(array $data): self { $this->data = $data; return $this; }
    public function getReceivedAt(): \DateTimeImmutable { return $this->receivedAt; }
    public function isProcessed(): bool { return $this->processed; }
    public function setProcessed(bool $processed): self { $this->processed = $processed; return $this; }
}
