<?php

namespace App\Repositories;

class JsonRecordRepository implements RecordRepositoryInterface
{
    protected string $path;
    protected array $records;

    public function __construct(string $path = 'app/records.json')
    {
        $this->path = storage_path($path);
        $this->records = $this->load();
    }

    protected function load(): array
    {
        return file_exists($this->path) // not a huge fan of the filesystem calls but just making it happen
            ? json_decode(file_get_contents($this->path), true) ?? []
            : [];

        // What if the file is corrupted somehow?
    }

    protected function persist(): void
    {
        file_put_contents($this->path, json_encode($this->records, JSON_PRETTY_PRINT)); // also doesn't make unit testing easy
    }

    public function all(): array
    {
        return $this->records;
    }

    public function find(int $index): ?array
    {
        return $this->records[$index] ?? null;
    }

    public function create(array $data): array
    {
        $this->records[] = $data;
        $this->persist();
        return end($this->records);
    }

    public function update(int $index, array $data): ?array
    {
        if (!isset($this->records[$index])) {
            return null;
        }

        $this->records[$index] = array_merge($this->records[$index], $data);
        $this->persist();

        return $this->records[$index];
    }

    public function delete(int $index): bool
    {
        if (!isset($this->records[$index])) {
            return false;
        }

        unset($this->records[$index]);
        $this->records = array_values($this->records); // resetting keys
        $this->persist();

        return true;
    }

    public function search(string $term): array
    {
        $term = strtolower($term);

        return array_values(array_filter($this->records, function ($record) use ($term) {
            return str_contains(strtolower($record['first_name']), $term)
                || str_contains(strtolower($record['last_name']), $term)
                || str_contains(strtolower($record['email']), $term)
                || str_contains(strtolower($record['phone']), $term);
        }));
    }
}
