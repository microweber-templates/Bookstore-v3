<?php

namespace Templates\Bookstore\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class BookstoreTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Bookstore';

    protected string $moduleNameLower = 'bookstore';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
