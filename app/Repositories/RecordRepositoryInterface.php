<?php

namespace App\Repositories;

interface RecordRepositoryInterface
{
    public function all(): array;
    public function find(int $id): ?array;
    public function create(array $data): array;
    public function update(int $index, array $data): ?array;
    public function delete(int $index): bool;
    public function search(string $term): ?array;
}
