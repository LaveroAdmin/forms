<?php

namespace LaveroAdmin\Admin\Forms;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use LaveroAdmin\Admin\Admin;
use LaveroAdmin\Admin\Extension;

class Forms extends Extension
{
    public static function boot(): void
    {
        Admin::extend('forms', __CLASS__);

        if (static::disabled()) {
            return;
        }

        parent::routes(function (Router $router) {
            $router->resource('forms/submissions', 'LaveroAdmin\Admin\Forms\Controllers\SubmissionController', ['as' => 'forms']);
            $router->resource('forms/definitions', 'LaveroAdmin\Admin\Forms\Controllers\FormController', ['as' => 'forms']);
        });

        $throttle = (string) static::config('throttle', '20,1');
        Route::middleware(['web', 'throttle:' . $throttle])
            ->post('forms/{slug}/submit', 'LaveroAdmin\Admin\Forms\Controllers\PublicSubmitController@submit')
            ->name('forms.public.submit');
    }

    public static function import(): void
    {
        parent::createMenu('Forms & Leads', 'forms', 'icon-inbox', 0, [
            ['title' => 'Submissions', 'path' => 'forms/submissions', 'uri' => 'forms/submissions', 'icon' => 'icon-envelope-open'],
            ['title' => 'Form Definitions', 'path' => 'forms/definitions', 'uri' => 'forms/definitions', 'icon' => 'icon-list'],
        ]);
        parent::createPermission('Forms & Leads', 'ext.forms', 'forms*');
    }
}
