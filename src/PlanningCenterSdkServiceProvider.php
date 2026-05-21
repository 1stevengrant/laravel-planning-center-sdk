<?php

namespace Stevengrant\PlanningCenterSdk;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Stevengrant\PlanningCenterSdk\Commands\PlanningCenterSdkCommand;

class PlanningCenterSdkServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('planning-center-sdk')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_planning_center_sdk_table')
            ->hasCommand(PlanningCenterSdkCommand::class);
    }
}
