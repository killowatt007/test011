<?php
namespace BS\Modules\Core\App\Services;

use BS\Modules\Core\App\Module;
use Illuminate\Routing\Route;

class ModuleManager
{
    /** @var array<string, Module> */
    protected array $modules = [];

    public function register(Module $module): void
    {
        $this->modules[$module->key()] = $module;
    }

    public function isEnabled(string $module, $return = null)
    {
        return isset($this->modules[$module]) ? $return : false;
    }

    public function keys(): array
    {
        return array_keys($this->modules);
    }

    public function getByRoute(Route $route): Module
    {
        [$controllerClass] = explode('@', $route?->getActionName() ?? '@');
        return $this->getByClass($controllerClass);
    }

    public function getByClass(string $class): Module
    {
        $path = (new \ReflectionClass($class))->getFileName();
        preg_match('#/modules/([^/]+)/([^/]+)/#', $path, $matches);

        [$_, $category, $name] = $matches;

        return $this->get("$category:$name");
    }

    public function get(string $key): ?Module
    {
        return $this->modules[$key] ?? null;
    }

    public function all(): array
    {
        return array_values($this->modules);
    }
}
