<?php

namespace Appoly\MailWeb\Tests;

use Orchestra\Testbench\TestCase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Auth\User;
use Appoly\MailWeb\MailWebServiceProvider;
use Illuminate\Routing\Middleware\SubstituteBindings;

class MailWebTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(new User);
        Gate::define('view-mailweb', fn (User $user) => true);
        $this->app['router']->middleware(SubstituteBindings::class)->group(function () {
            $this->app['router']->mailweb();
        });
    }

    protected function getEnvironmentSetUp($app)
    {
        // Setup default database to use sqlite :memory:
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    protected function getPackageProviders($app)
    {
        return [
            MailWebServiceProvider::class,
        ];
    }
}
