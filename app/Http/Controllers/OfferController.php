<?php

namespace App\Http\Controllers;

use App\DTOs\OfferDTO;
use App\Http\Requests\StoreOfferRequest;
use App\Http\Requests\UpdateOfferRequest;
use App\Http\Resources\OfferResource;
use App\Models\Offer;
use App\Services\OfferService;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function __construct(
        private readonly OfferService $service
    ) {}

    public function index()
    {
        return OfferResource::collection($this->service->getAll());
    }

    public function store(StoreOfferRequest $request)
    {
        $dto = OfferDTO::fromArray($request->validated());

        return (new OfferResource($this->service->create($dto)))
            ->response()->setStatusCode(201);
    }

    public function show(int $id)
    {
        return new OfferResource($this->service->find($id));
    }

    public function update(UpdateOfferRequest $request, Offer $offer)
    {
        $dto = OfferDTO::fromArray($request->validated());

        return new OfferResource($this->service->update($offer, $dto));
    }

    public function destroy(Offer $offer)
    {
        return response()->json([
            'message' => 'Offers are retained for history. Cancel an active offer instead.',
        ], 409);
    }

    public function activate(Request $request, Offer $offer)
    {
        return new OfferResource(
            $this->service->activate($offer, (int) $request->user()->id)
        );
    }

    public function cancel(Request $request, Offer $offer)
    {
        return new OfferResource(
            $this->service->cancel($offer, (int) $request->user()->id)
        );
    }

    public function active()
    {
        return OfferResource::collection($this->service->getActiveOffers());
    }
}
