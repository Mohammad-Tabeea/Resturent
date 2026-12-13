<?php

namespace App\Repositories\Interfaces;

use App\DTOs\ContactUsDTO;

interface ContactUSRepositoryInterface
{
    public function createOrUpdateContactInfo(ContactUsDTO $contactUsDTO): ContactUsDTO;

    public function getContactInfo(): ContactUsDTO;
}

