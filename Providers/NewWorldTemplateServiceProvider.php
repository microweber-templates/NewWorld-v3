<?php

namespace Templates\NewWorld\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class NewWorldTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'NewWorld';

    protected string $moduleNameLower = 'newworld';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
