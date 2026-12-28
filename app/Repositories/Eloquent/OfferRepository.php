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
            'is_active' => false,
            'start_date' => null,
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
            'end_date' => $dto->end_date,
            'image' => $dto->image,
        ]);

        $offer->foods()->sync($dto->foods);

        return $offer->fresh('foods');
    }

    public function delete(Offer $offer): bool
    {
        return false;
    }

    public function getActiveOffers()
    {
        return Offer::with('foods')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('start_date')->orWhere('start_date', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')->orWhere('end_date', '>=', now());
            })
            ->get();
    }
}
