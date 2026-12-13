<?php

namespace App\Services;

use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Repositories\Interfaces\ContactUSRepositoryInterface;
use App\Repositories\Interfaces\FoodRepositoryInterface;
use App\Repositories\Interfaces\OfferRepositoryInterface;

class HomeService
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly FoodRepositoryInterface $foodRepository,
        private readonly ContactUSRepositoryInterface $contactUSRepository,
        private readonly OfferRepositoryInterface $offerRepository
    ) {
    }

    public function getHomeData()
    {
        return [
            'foodsAvailable' => $this->foodRepository->getAvailableFoods(),
            'foodsFeatured' => $this->foodRepository->getFeaturedFoods(),
            'categories' => $this->categoryRepository->getActiveCategories(),
            'contactInfo' => $this->contactUSRepository->getContactInfo(),
            'foodsOffers' => $this->offerRepository->getActiveOffers(),

        ];
    }
}
