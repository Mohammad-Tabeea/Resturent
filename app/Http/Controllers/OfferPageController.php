<?php

namespace App\Http\Controllers;

use App\Models\Offer;

class OfferPageController extends Controller
{
    public function show(Offer $offer)
    {
        $offer->load('foods');

        return view(
            'offers.show',
            compact('offer')
        );
    }
}