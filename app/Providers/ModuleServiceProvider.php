<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Module;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (!Schema::hasTable('modules')) {
            return;
        }

        $modules = Module::where('is_active', true)->get();

        foreach ($modules as $module) {
            $routesFile = app_path("Modules/" . ucfirst($module->slug) . "/routes.php");

            if (file_exists($routesFile)) {
                $this->loadRoutesFrom($routesFile);
            }

            $viewsPath = resource_path("views/modules/{$module->slug}");

            if (is_dir($viewsPath)) {
                $this->loadViewsFrom($viewsPath, $module->slug);
            }
        }
    }
}
