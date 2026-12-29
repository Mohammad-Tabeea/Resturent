<?php

namespace App\Http\Controllers;

use App\DTOs\OfferDTO;
use App\Http\Requests\StoreOfferRequest;
use App\Http\Requests\UpdateOfferRequest;
use App\Http\Resources\OfferResource;
use App\Models\Food;
use App\Models\Offer;
use App\Services\OfferService;
use App\Support\StorefrontCache;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function __construct(private readonly OfferService $service) {}

    public function index()
    {
        return view('admin.offers.index', [
            'offers' => $this->service->getAll(),
            'foods' => Food::query()->where('is_available', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreOfferRequest $request)
    {
        $this->service->create(OfferDTO::fromArray($request->validated()));
        StorefrontCache::invalidate();
        return redirect()->route('admin.offers.index')->with('success', 'Offer created. Activate it when ready.');
    }

    public function show(int $id)
    {
        return new OfferResource($this->service->find($id));
    }

    public function update(UpdateOfferRequest $request, Offer $offer)
    {
        $this->service->update($offer, OfferDTO::fromArray($request->validated()));
        StorefrontCache::invalidate();
        return redirect()->route('admin.offers.index')->with('success', 'Offer updated.');
    }

    public function destroy(Offer $offer)
    {
        return redirect()->route('admin.offers.index')->withErrors([
            'offer' => 'Offers are retained for history. Cancel an active offer instead.',
        ]);
    }

    public function activate(Request $request, Offer $offer)
    {
        $this->service->activate($offer, (int) $request->user()->id);
        StorefrontCache::invalidate();
        return redirect()->route('admin.offers.index')->with('success', 'Offer activated immediately.');
    }

    public function cancel(Request $request, Offer $offer)
    {
        $this->service->cancel($offer, (int) $request->user()->id);
        StorefrontCache::invalidate();
        return redirect()->route('admin.offers.index')->with('success', 'Offer cancelled.');
    }

    public function active()
    {
        return OfferResource::collection($this->service->getActiveOffers());
    }
}
