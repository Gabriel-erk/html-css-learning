<?php

namespace Culturama\src\Domain\Model;

use DateTimeImmutable;

class User
{
    private ?int $id;
    private string $name;
    private int $age;
    private DateTimeImmutable $birthDate;
    private string $email;
    private ?string $phoneNumber;
    private string $imageUrl;
    private string $gender;
    private string $maritalStatus;
    private string $state;
    private string $city;

    /**
     * @param int|null $id
     * @param string $name
     * @param int $age
     * @param DateTimeImmutable $birthDate
     * @param string $email
     * @param string|null $phoneNumber
     * @param string $imageUrl
     * @param string $gender
     * @param string $maritalStatus
     * @param string $state
     * @param string $city
     */
    public function __construct(?int $id, string $name, int $age, DateTimeImmutable $birthDate, string $email, ?string $phoneNumber, string $imageUrl, string $gender, string $maritalStatus, string $state, string $city)
    {
        $this->id = $id;
        $this->name = $name;
        $this->age = $age;
        $this->birthDate = $birthDate;
        $this->email = $email;
        $this->phoneNumber = $phoneNumber;
        $this->imageUrl = $imageUrl;
        $this->gender = $gender;
        $this->maritalStatus = $maritalStatus;
        $this->city = $city;
        $this->state = $state;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        if (is_null($this->id)) {
            $this->id = $id;
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setAge(int $age): void
    {
        $this->age = $age;
    }

    public function getBirthDate(): DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(DateTimeImmutable $birthDate): void
    {
        $this->birthDate = $birthDate;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getPhoneNumber(): ?string
    {
        return $this->phoneNumber;
    }

    public function setPhoneNumber(?string $phoneNumber): void
    {
        $this->phoneNumber = $phoneNumber;
    }

    public function getImageUrl(): string
    {
        return $this->imageUrl;
    }

    public function setImageUrl(string $imageUrl): void
    {
        $this->imageUrl = $imageUrl;
    }

    public function getGender(): string
    {
        return $this->gender;
    }

    public function setGender(string $gender): void
    {
        $this->gender = $gender;
    }

    public function getMaritalStatus(): string
    {
        return $this->maritalStatus;
    }

    public function setMaritalStatus(string $maritalStatus): void
    {
        $this->maritalStatus = $maritalStatus;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function setState(string $state): void
    {
        $this->state = $state;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function setCity(string $city): void
    {
        $this->city = $city;
    }
}