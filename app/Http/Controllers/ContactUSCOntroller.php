<?php

namespace App\Http\Controllers;

use App\DTOs\ContactUsDTO;
use App\Http\Requests\ContactUsRequest;
use App\services\ContactUSService;

class ContactUSCOntroller extends Controller
{
    public function __construct(private ContactUSService $contactUSService)
    {
    }

    public function getContactInfo()
    {
        $contactInfo = $this->contactUSService->getContactInfo();

        return view('home', compact('contactInfo'));
    }

    public function createOrUpdateContactInfo(ContactUsRequest $request)
    {
        $contactUsDTO = new ContactUsDTO(
            address: $request->address,
            phone: $request->phone,
            email: $request->email,
            start_working_hours: $request->start_working_hours,
            end_working_hours: $request->end_working_hours,
            google_map: $request->google_map
        );

        $updatedContactInfo = $this->contactUSService->createOrUpdateContactInfo($contactUsDTO);

        return response()->json($updatedContactInfo);
    }
}
