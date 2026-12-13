<?php

namespace App\Repositories\Interfaces;

use App\DTOs\OfferDTO;
use App\Models\Offer;

interface OfferRepositoryInterface
{
    public function getAll();

    public function find(int $id): Offer;

    public function create(OfferDTO $dto): Offer;

    public function update(Offer $offer, OfferDTO $dto): Offer;

    public function delete(Offer $offer): bool;

    public function getActiveOffers();
}