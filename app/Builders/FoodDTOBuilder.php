<?php

namespace App\Builders;

use App\DTOs\FoodDTO;

class FoodDTOBuilder
{
    private ?int $category_id = null;
    private ?string $name = null;
    private ?string $description = null;
    private ?float $price = null;
    private ?string $image = null;
    private ?int $calories = null;
    private ?int $preparation_time = null;
    private bool $is_featured = false;
    private bool $is_available = true;

    public function name(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function price(float $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function category_id(int $category_id): self
    {
        $this->category_id = $category_id;

        return $this;
    }

    public function image(?string $image): self
    {
        $this->image = $image;

        return $this;
    }

    public function description(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function calories(?int $calories): self
    {
        $this->calories = $calories;

        return $this;
    }

    public function preparation_time(?int $preparation_time): self
    {
        $this->preparation_time = $preparation_time;

        return $this;
    }

    public function is_featured(bool $is_featured): self
    {
        $this->is_featured = $is_featured;

        return $this;
    }

    public function is_available(bool $is_available): self
    {
        $this->is_available = $is_available;

        return $this;
    }

    public function build(): FoodDTO
    {
        if (
            $this->category_id === null ||
            $this->name === null ||
            $this->price === null
        ) {
            throw new \LogicException(
                'Category ID, name, and price are required.'
            );
        }

        return new FoodDTO(
            category_id: $this->category_id,
            name: $this->name,
            description: $this->description,
            price: $this->price,
            image: $this->image,
            calories: $this->calories,
            preparation_time: $this->preparation_time,
            is_featured: $this->is_featured,
            is_available: $this->is_available,
        );
    }
}
