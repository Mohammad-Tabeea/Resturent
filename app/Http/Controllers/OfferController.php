<?php

namespace App\Http\Controllers;

use App\DTOs\OfferDTO;
use App\Http\Requests\StoreOfferRequest;
use App\Http\Requests\UpdateOfferRequest;
use App\Http\Resources\OfferResource;
use App\Models\Offer;
use App\Services\OfferService;

class OfferController extends Controller
{
    public function __construct(
        private readonly OfferService $service
    ) {
    }

    public function index()
    {
        return OfferResource::collection(
            $this->service->getAll()
        );
    }

    public function store(
        StoreOfferRequest $request
    ) {
        $dto = OfferDTO::fromArray(
            $request->validated()
        );

        return new OfferResource(
            $this->service->create($dto)
        );
    }

    public function show(int $id)
    {
        return new OfferResource(
            $this->service->find($id)
        );
    }

    public function update(
        UpdateOfferRequest $request,
        Offer $offer
    ) {
        $dto = OfferDTO::fromArray(
            $request->validated()
        );

        return new OfferResource(
            $this->service->update(
                $offer,
                $dto
            )
        );
    }

    public function destroy(
        Offer $offer
    ) {
        $this->service->delete($offer);

        return response()->noContent();
    }

    public function active()
    {
        return OfferResource::collection(
            $this->service->getActiveOffers()
        );
    }
}