<?php
namespace BS\Modules\Core\App;

use Illuminate\Support\Str;

class Module
{
    private string $key;
    private ModuleEventManager $event;

    private ?string $path = null;
    private ?string $space = null;
    private ?string $root = null;

    public function __construct(
        protected string $category,
        protected string $name,
    ) {
        $this->key = "$category:$name";
        $this->event = new ModuleEventManager($this);
    }

    public function category(): string { return $this->category; }
    public function name(): string { return $this->name; }
    public function key(): string { return $this->key; }
    public function event(): ModuleEventManager { return $this->event; }

    public function config(?string $key = null, $default = null)
    {
        $fullKey = $this->key . ($key ? ".$key" : '');
        return config($fullKey, $default);
    }

    public function getRoot(): string
    {
        if (!$this->root) {
            $this->root = strtolower("{$this->category}/{$this->name}/src");
        }

        return $this->root;
    }

    public function getSpace(): string
    {
        if (!$this->space) {
            $category = $this->category !== 'bs' ? strtoupper($this->category) : '';
            $part = collect(explode('.', $this->getRouteAs()))
                ->map(fn ($part) => Str::studly($part))
                ->implode('\\');

            $this->space  = "BS";
            $this->space .= $category ? "\\{$category}" : '';
            $this->space .= "\\Modules\\$part\\App";
        }

        return $this->space;
    }

    public function getRouteAs(): string
    {
        if (!$this->path) {
            $this->path = $this->config('route.as') ?? str_replace('-', '.', $this->name);
        }

        return $this->path;
    }
}
