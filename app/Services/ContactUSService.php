<?php

namespace App\Services;

use App\DTOs\ContactUsDTO;
use App\Models\ContactUS;
use App\Repositories\Interfaces\ContactUSRepositoryInterface;


class ContactUSService
{
    public function __construct(private ContactUSRepositoryInterface $contactUSRepository)
    {
    }
public function createOrUpdateContactInfo(ContactUsDTO $contactUsDTO): ContactUsDTO
    {
        return $this->contactUSRepository->createOrUpdateContactInfo($contactUsDTO);
    }

    public function getContactInfo(): ContactUsDTO
    {
        return $this->contactUSRepository->getContactInfo();
    }
}
        
    