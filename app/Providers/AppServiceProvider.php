<?php

namespace App\Providers;

use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Eloquent\FoodRepository;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Repositories\Interfaces\FoodRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\OfferRepositoryInterface;
use App\Repositories\Eloquent\OfferRepository;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CategoryRepositoryInterface::class,
            CategoryRepository::class,
        );

        $this->app->bind(
            FoodRepositoryInterface::class,
            FoodRepository::class,
        );

            $this->app->bind(
                \App\Repositories\Interfaces\ContactUSRepositoryInterface::class,
                \App\Repositories\Eloquent\ContactUSRepository::class,
            );

        $this->app->bind(
            OfferRepositoryInterface::class,
            OfferRepository::class
        );

        $this->app->bind(
            \App\Repositories\Interfaces\AuthRepositoryInterface::class,
            \App\Repositories\Eloquent\AuthRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
