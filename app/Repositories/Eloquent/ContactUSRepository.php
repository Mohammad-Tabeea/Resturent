<?php

namespace App\Repositories\Eloquent;


use App\DTOs\ContactUsDTO;
use App\Models\ContactUS;
use App\Repositories\Interfaces\ContactUSRepositoryInterface;


class ContactUSRepository implements ContactUSRepositoryInterface
{
    public function createOrUpdateContactInfo(ContactUsDTO $contactUsDTO): ContactUsDTO
    {
        $contactInfo = ContactUS::first();

        if ($contactInfo) {
            $contactInfo->update([
                'address' => $contactUsDTO->address,
                'phone' => $contactUsDTO->phone,
                'email' => $contactUsDTO->email,
                'start_working_hours' => $contactUsDTO->start_working_hours,
                'end_working_hours' => $contactUsDTO->end_working_hours,
                'google_map' => $contactUsDTO->google_map,
            ]);
        } else {
            $contactInfo = ContactUS::create([
                'address' => $contactUsDTO->address,
                'phone' => $contactUsDTO->phone,
                'email' => $contactUsDTO->email,
                'start_working_hours' => $contactUsDTO->start_working_hours,
                'end_working_hours' => $contactUsDTO->end_working_hours,
                'google_map' => $contactUsDTO->google_map,
            ]);
        }

        return new ContactUsDTO(
            address: $contactInfo->address,
            phone: $contactInfo->phone,
            email: $contactInfo->email,
            start_working_hours: $contactInfo->start_working_hours,
            end_working_hours: $contactInfo->end_working_hours,
            google_map: $contactInfo->google_map
        );
    }

    public function getContactInfo(): ContactUsDTO
    {
        $contactInfo = ContactUS::first();

        if (!$contactInfo) {
            throw new \Exception('Contact information not found.');
        }

        return new ContactUsDTO(
            address: $contactInfo->address,
            phone: $contactInfo->phone,
            email: $contactInfo->email,
            start_working_hours: $contactInfo->start_working_hours,
            end_working_hours: $contactInfo->end_working_hours,
            google_map: $contactInfo->google_map
        );
    }
}