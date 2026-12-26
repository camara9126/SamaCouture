<?php

namespace App\Observers;

use App\Models\Company;
use App\Services\SubscriptionService;

class CompanyObserver
{
    public function __construct(private SubscriptionService $subscriptions)
    {
    }

    public function created(Company $company): void
    {
        $this->subscriptions->activateStandardForCompany($company);
    }
}