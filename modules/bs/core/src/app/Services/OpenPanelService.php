<?php

namespace BS\Modules\Core\app\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class OpenPanelService
{
    private ?string $activeTab = null;

    private function getCurrentPath(): array
    {
        $routeName = Route::current()->getName();
        $routeParams = Route::current()->parameters();

        $path = [$routeName];
        if (!empty($routeParams)) {
            $path[] = $routeParams;
        }

        return $path;
    }

    private function getData(): array
    {
        return Cache::get(auth()->id(), []);
    }

    private function findTabById($id)
    {
        $result = null;

        foreach (Arr::get($this->getData(), 'tabs', []) as $tabId => $tab) {
            if ($tabId == $id) {
                $result = $tab;
                break;
            }
        }

        return $result;
    }

    public function setActiveTab(?string $requestTabId = null): ?array
    {
        $data = $this->getData();
        $currentActiveTabId = Arr::get($this->getData(), 'activeTab');
        $currentPath = $this->getCurrentPath();
        $activeTabId = null;
        $result = null;

        if ($requestTabId) {
            $foundTab = $this->findTabById($requestTabId);

            if (!$foundTab) {
                $activeTabId = $requestTabId;
                Arr::set($data, 'tabs.'. $activeTabId, ['path' => $currentPath]);
            }
            else {
                if ($requestTabId != $currentActiveTabId) {
                    $activeTabId = $requestTabId;
                }
            }
        }
        else {
            $currentTab = $this->findTabById($currentActiveTabId);

            if (!$currentTab || $currentTab['path'] != $currentPath) {
                $foundTabId = null;

                foreach (Arr::get($data, 'tabs', []) as $tabId => $tab) {
                    if ($tab['path'] == $currentPath) {
                        $foundTabId = $tabId;
                    }
                }

                if ($foundTabId) {
                    $result['newActiveTabId'] = $activeTabId = $foundTabId;
                }
                else {
                    $activeTabId = $currentPath[0] != 'dashboard.index' ? (string) Str::uuid() : 'home';
                    Arr::set($data, 'tabs.'. $activeTabId, ['path' => $currentPath]);

                    if ($activeTabId != 'home') {
                        $result['newTabId'] = $activeTabId;
                    }
                }
            }
        }

        if ($activeTabId) {
            Arr::set($data, 'activeTab', $activeTabId);
            Cache::put(auth()->id(), $data, null);
        }

        return $result;
    }

    public function checkAgent(string $userAgent): bool
    {
        $result = true;
        $data = $this->getData();
        $agentId = hash('sha256', $userAgent);
        $agent = Arr::get($data, 'agent');

        if ($agent && $agent != $agentId) {
            Cache::forget(auth()->id());
            $this->putAgent($agentId);

            $result = false;
        }
        else {
            $this->putAgent($agentId);
        }

        return $result;
    }

    private function putAgent($agentId): void
    {
        $data = $this->getData();
        Arr::set($data, 'agent', $agentId);
        Cache::put(auth()->id(), $data, null);
    }

    private function getActiveTabId(): string
    {
        if ($this->activeTab === null) {
            $this->activeTab = Arr::get($this->getData(), 'activeTab');
        }

        return $this->activeTab;
    }

    public function put(string $key, mixed $value): mixed
    {
        $data = $this->getData();
        $key = 'tabs.'. $this->getActiveTabId() .'.data.'. $key;

        Arr::set($data, $key, $value);
        Cache::put(auth()->id(), $data);

        return $value;
    }

    public function get(?string $key = null, mixed $default = null): mixed
    {
        $key = 'tabs.'. $this->getActiveTabId() .'.data'. ($key ? '.'.$key : '');
        return Arr::get($this->getData(), $key, $default);
    }

    public function collect(?string $key = null, mixed $default = null): Collection
    {
        return collect($this->get($key, $default));
    }

    public function closeTab(string $key): void
    {
        $data = $this->getData();
        $key = 'tabs.'. $key;

        Arr::forget($data, $key);
        Cache::put(auth()->id(), $data, null);
    }

    public function request(string $controller, string $key, mixed $default = null): mixed
    {
        $result = false;
        $request = request();
        $fullKey = $controller .'.'. ($key ?: '.'.str_replace(":", '.', $key));

        if ($request->isMethod('post')) {
            $keyGet = str_replace("{$request->route()->getActionMethod()}:", '', $key);
            $all = $request->all();
            $isset = !$key || Arr::has($all, $keyGet);

            if ($isset) {
                $result = $this->put($fullKey, ($key ? Arr::get($all, $keyGet) : $all));
            }
        }

        if ($result === false) {
            $result = $this->get($fullKey);
        }

        return $result ?? $default;
    }
}
