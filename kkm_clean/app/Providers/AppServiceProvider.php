<?php

namespace App\Providers;

use App\Contracts\CustomerManagementInterface;
use App\Contracts\OrderManagementInterface;
use App\Contracts\PaymentGatewayInterface;
use App\Contracts\ProductManagementInterface;
use App\Services\OrderService;
use App\Services\Payment\CodPaymentService;
use App\Services\ProductService;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CustomerManagementInterface::class, UserService::class);
        $this->app->bind(OrderManagementInterface::class, OrderService::class);
        $this->app->bind(ProductManagementInterface::class, ProductService::class);
        $this->app->bind(PaymentGatewayInterface::class, CodPaymentService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

