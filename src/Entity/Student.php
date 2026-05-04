<?php
declare(strict_types=1);
namespace App\Library\Entity;

class Student 
{
    private ?int $id;
    private string $name;
    private string $email;
    private string $course;

    public function __construct(
        string $name,
        string $email,
        string $course,
        ?int $id = null
    ) {
        $this->name  = $name;
        $this->email = $email;
        $this->course = $course;
        $this->id    = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getCourse(): string
    {
        return $this->course;
    }

    public function setCourse(string $course): self
    {
        $this->course = $course;
        return $this;
    }
}