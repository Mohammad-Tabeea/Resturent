<?php

namespace App\Repositories\Eloquent;

use App\DTOs\OfferDTO;
use App\Models\Offer;
use App\Repositories\Interfaces\OfferRepositoryInterface;

class OfferRepository implements OfferRepositoryInterface
{
    public function getAll()
    {
        return Offer::with('foods')->latest()->paginate();
    }

    public function find(int $id): Offer
    {
        return Offer::with('foods')->findOrFail($id);
    }

    public function create(OfferDTO $dto): Offer
    {
        $offer = Offer::create([
            'title' => $dto->title,
            'description' => $dto->description,
            'discount_percentage' => $dto->discount_percentage,
            'is_active' => $dto->is_active,
            'start_date' => $dto->start_date,
            'end_date' => $dto->end_date,
            'image' => $dto->image,
        ]);

        $offer->foods()->sync($dto->foods);

        return $offer->load('foods');
    }

    public function update(Offer $offer, OfferDTO $dto): Offer
    {
        $offer->update([
            'title' => $dto->title,
            'description' => $dto->description,
            'discount_percentage' => $dto->discount_percentage,
            'is_active' => $dto->is_active,
            'start_date' => $dto->start_date,
            'end_date' => $dto->end_date,
            'image' => $dto->image,
        ]);

        $offer->foods()->sync($dto->foods);

        return $offer->fresh('foods');
    }

    public function delete(Offer $offer): bool
    {
        return $offer->delete();
    }

    public function getActiveOffers()
    {
        return Offer::with('foods')
            ->where('is_active', true)
            ->get();
    }
}