<?php

namespace App\Core;

use Illuminate\Contracts\Foundation\Application;

class ModuleManager
{
    /** @var array<string, object> */
    private array $loadedModules = [];

    public function __construct(private readonly Application $app)
    {
    }

    public function bootConfiguredModules(): void
    {
        $modules = config('modules.modules', []);

        uasort($modules, static fn (array $a, array $b): int => ($a['priority'] ?? 99) <=> ($b['priority'] ?? 99));

        foreach ($modules as $name => $meta) {
            if (!($meta['enabled'] ?? false)) {
                continue;
            }

            $class = $meta['class'] ?? null;
            if ($class && class_exists($class)) {
                $instance = $this->app->make($class);
                if (method_exists($instance, 'register')) {
                    $instance->register($this->app);
                }
                if (method_exists($instance, 'boot')) {
                    $instance->boot($this->app);
                }
                $this->loadedModules[$name] = $instance;
            }
        }
    }

    /**
     * @return array<string, object>
     */
    public function loaded(): array
    {
        return $this->loadedModules;
    }
}
