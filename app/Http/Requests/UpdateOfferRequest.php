<?php

namespace App\Http\Requests;

class UpdateOfferRequest extends StoreOfferRequest
{
    // Activation is a separate command; clients cannot edit lifecycle fields.
}
