<?php
namespace BS\Modules\Core\app;

class DataCollector
{
    /** @var array<string, DataBucket> */
    private array $buckets = [];

    protected function register(string $channel): DataBucket
    {
        if (!isset($this->buckets[$channel])) {
            $this->buckets[$channel] = new DataBucket();
        }

        return $this->buckets[$channel];
    }

    protected function addTo(string $channel, string $key, mixed $data): static
    {
        $this->register($channel)->add($key, $data);
        return $this;
    }

    public function all(): array
    {
        return collect($this->buckets)
            ->map(fn (DataBucket $bucket) => $bucket->all())
            ->toArray();
    }
}
