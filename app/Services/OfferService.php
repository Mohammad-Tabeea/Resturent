<?php

namespace App\Services;

use App\DTOs\OfferDTO;
use App\Models\Offer;
use App\Repositories\Interfaces\OfferRepositoryInterface;

class OfferService
{
    public function __construct(
        private readonly OfferRepositoryInterface $repository
    ) {}

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function find(int $id)
    {
        return $this->repository->find($id);
    }

    public function create(OfferDTO $dto)
    {
        return $this->repository->create($dto);
    }

    public function update(Offer $offer, OfferDTO $dto)
    {
        return $this->repository->update($offer, $dto);
    }

    public function delete(Offer $offer)
    {
        return $this->repository->delete($offer);
    }

    public function getActiveOffers()
    {
        return $this->repository->getActiveOffers();
    }
}