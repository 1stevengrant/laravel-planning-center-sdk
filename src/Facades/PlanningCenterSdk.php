<?php

namespace Stevengrant\PlanningCenterSdk\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Stevengrant\PlanningCenterSdk\PlanningCenterSdk
 */
class PlanningCenterSdk extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Stevengrant\PlanningCenterSdk\PlanningCenterSdk::class;
    }
}
