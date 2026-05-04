<?php
declare(strict_types=1);

namespace App\Library\Entity;

/**
 * Represents a student entity in the Library System.
 *
 * This entity class holds all data related to a single student
 * and provides getters and setters for accessing its properties.
 *
 * @author Abegail R. Callos
 * @since 2026-05-04
 */
class Student
{
    /** @var ?int The unique student identifier */
    private ?int $id;

    /** @var string The student full name */
    private string $name;

    /** @var string The student email address */
    private string $email;

    /** @var string The student course */
    private string $course;

    /**
     * Initializes a Student entity with the given data.
     *
     * @param string $name The student full name
     * @param string $email The student email address
     * @param string $course The student course
     * @param ?int $id The unique student identifier
     */
    public function __construct(
        string $name,
        string $email,
        string $course,
        ?int $id = null
    ) {
        $this->name   = $name;
        $this->email  = $email;
        $this->course = $course;
        $this->id     = $id;
    }

    /**
     * Returns the student ID.
     *
     * @return ?int The student ID
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Sets the student ID.
     *
     * @param ?int $id The student ID
     * @return self
     */
    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Returns the student name.
     *
     * @return string The student name
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Sets the student name.
     *
     * @param string $name The student name
     * @return self
     */
    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    /**
     * Returns the student email.
     *
     * @return string The student email
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * Sets the student email.
     *
     * @param string $email The student email
     * @return self
     */
    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    /**
     * Returns the student course.
     *
     * @return string The student course
     */
    public function getCourse(): string
    {
        return $this->course;
    }

    /**
     * Sets the student course.
     *
     * @param string $course The student course
     * @return self
     */
    public function setCourse(string $course): self
    {
        $this->course = $course;
        return $this;
    }
}