<?php

namespace App\Services;

use App\DTOs\OfferDTO;
use App\Models\Food;
use App\Models\Offer;
use App\Repositories\Interfaces\OfferRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

    public function create(OfferDTO $dto): Offer
    {
        $this->assertSingleFood($dto->foods);

        return DB::transaction(function () use ($dto) {
            Food::query()->lockForUpdate()->findOrFail($dto->foods[0]);
            return $this->repository->create($dto);
        });
    }

    public function update(Offer $offer, OfferDTO $dto): Offer
    {
        $this->assertSingleFood($dto->foods);

        return DB::transaction(function () use ($offer, $dto) {
            $lockedOffer = Offer::query()->lockForUpdate()->findOrFail($offer->id);

            if ($lockedOffer->is_active || $lockedOffer->cancelled_at !== null) {
                throw ValidationException::withMessages([
                    'offer' => 'Active or cancelled offers cannot be edited.',
                ]);
            }

            Food::query()->lockForUpdate()->findOrFail($dto->foods[0]);

            return $this->repository->update($lockedOffer, $dto);
        }, 3);
    }

    public function activate(Offer $offer, int $actorId): Offer
    {
        return DB::transaction(function () use ($offer, $actorId) {
            $offer = Offer::query()->lockForUpdate()->findOrFail($offer->id);
            $foodId = $offer->foods()->value('foods.id');

            if (!$foodId || $offer->foods()->count() !== 1) {
                throw ValidationException::withMessages([
                    'foods' => 'An offer must target exactly one product.',
                ]);
            }

            Food::query()->lockForUpdate()->findOrFail($foodId);

            if ($offer->is_active || $offer->cancelled_at !== null) {
                throw ValidationException::withMessages([
                    'offer' => 'This offer is already active.',
                ]);
            }

            if (!$offer->end_date || $offer->end_date->lte(now())) {
                throw ValidationException::withMessages([
                    'end_date' => 'The offer must have an expiry date in the future.',
                ]);
            }

            $conflict = Offer::query()
                ->where('is_active', true)
                ->where('id', '!=', $offer->id)
                ->whereHas('foods', fn ($query) => $query->where('foods.id', $foodId))
                ->whereNotNull('start_date')
                ->where('start_date', '<=', now())
                ->whereNotNull('end_date')
                ->where('end_date', '>', now())
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'foods' => 'This product already has an active offer.',
                ]);
            }

            $offer->forceFill([
                'is_active' => true,
                'start_date' => now(),
                'activated_at' => now(),
                'activated_by' => $actorId,
                'cancelled_at' => null,
                'cancelled_by' => null,
            ])->save();

            return $offer->load('foods');
        }, 3);
    }

    public function cancel(Offer $offer, int $actorId): Offer
    {
        return DB::transaction(function () use ($offer, $actorId) {
            $offer = Offer::query()->lockForUpdate()->findOrFail($offer->id);

            if (!$offer->is_active) {
                throw ValidationException::withMessages([
                    'offer' => 'Only an active offer can be cancelled.',
                ]);
            }

            $offer->forceFill([
                'is_active' => false,
                'cancelled_at' => now(),
                'cancelled_by' => $actorId,
            ])->save();

            return $offer->load('foods');
        }, 3);
    }

    public function delete(Offer $offer): bool
    {
        // Offers are retained as business history; use cancellation instead.
        return false;
    }

    public function getActiveOffers()
    {
        return $this->repository->getActiveOffers();
    }

    private function assertSingleFood(array $foodIds): void
    {
        if (count($foodIds) !== 1 || count(array_unique($foodIds)) !== 1) {
            throw ValidationException::withMessages([
                'foods' => 'Each offer must target exactly one product.',
            ]);
        }
    }
}
