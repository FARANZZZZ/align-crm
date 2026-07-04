<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider{
    protected $policies = [
        \App\Models\Lead::class => \App\Policies\LeadPolicy::class,
        \App\Models\Customer::class => \App\Policies\CustomerPolicy::class,
        \App\Models\Deal::class => \App\Policies\DealPolicy::class,
        \App\Models\Task::class => \App\Policies\TaskPolicy::class,
        \App\Models\Note::class => \App\Policies\NotePolicy::class,
    ];

}
