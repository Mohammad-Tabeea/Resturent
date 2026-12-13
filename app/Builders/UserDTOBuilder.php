<?php
namespace App\Builders;
use App\DTOs\UserDTO;
class UserDTOBuilder
{
    private UserDTO $dto;

    public function __construct() {
        $this->dto = new UserDTO();
    }

    public function name(string $name): self {
        $this->dto->name = $name;
        return $this;
    }

    public function email(string $email): self {
        $this->dto->email = $email;
        return $this;
    }

    public function password(string $password): self {
        $this->dto->password = $password;
        return $this;
    }

    public function phone(string $phone): self {
        $this->dto->phone = $phone;
        return $this;
    }

    public function address(string $address): self {
        $this->dto->address = $address;
        return $this;
    }

    public function status(string $status): self {
        $this->dto->status = $status;
        return $this;
    }

    public function build(): UserDTO {
        return $this->dto;
    }
}