<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Infrastructure\Auth\Repositories\UserRepositoryInterface::class,
            \App\Infrastructure\Auth\Repositories\EloquentUserRepository::class
        );

        $this->app->bind(
            \App\Infrastructure\Category\Repositories\CategoryRepositoryInterface::class,
            \App\Infrastructure\Category\Repositories\EloquentCategoryRepository::class
        );

        $this->app->bind(
            \App\Infrastructure\Brand\Repositories\BrandRepositoryInterface::class,
            \App\Infrastructure\Brand\Repositories\EloquentBrandRepository::class
        );

        $this->app->bind(
            \App\Infrastructure\Tax\Repositories\TaxRepositoryInterface::class,
            \App\Infrastructure\Tax\Repositories\EloquentTaxRepository::class
        );

        $this->app->bind(
            \App\Infrastructure\Commission\Repositories\CommissionRepositoryInterface::class,
            \App\Infrastructure\Commission\Repositories\EloquentCommissionRepository::class
        );

        $this->app->bind(
            \App\Infrastructure\Role\Repositories\RoleRepositoryInterface::class,
            \App\Infrastructure\Role\Repositories\EloquentRoleRepository::class
        );

        $this->app->bind(
            \App\Infrastructure\Attribute\Repositories\AttributeRepositoryInterface::class,
            \App\Infrastructure\Attribute\Repositories\EloquentAttributeRepository::class
        );

        $this->app->bind(
            \App\Infrastructure\Product\Repositories\ProductRepositoryInterface::class,
            \App\Infrastructure\Product\Repositories\EloquentProductRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
