# Adding a New Tool

1. Create a class implementing `App\Core\ToolInterface` inside `app/Modules/<ModuleName>/Tools/`.
2. Register the instance inside `<ModuleName>/Module.php` via `$registry->register(new MyNewTool())`.
3. Add the tool entry to `config/tools.php` and run `php artisan db:seed --class=ToolCatalogSeeder`.
4. Add unit coverage in `tests/Unit/ToolsExecutionTest.php`.
