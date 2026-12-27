# Module Guide

All modules are declared in `config/modules.php` and booted by `App\Providers\ModuleServiceProvider` via `ModuleManager`.

Each module provides a `Module.php` class implementing `register(Application $app)` to bind services and register `ToolInterface` implementations into `ToolRegistry`.
