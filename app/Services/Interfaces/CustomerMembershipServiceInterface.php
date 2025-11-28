<?php
namespace App\Services\Interfaces;

interface CustomerMembershipServiceInterface
{
    public function paginate(int $perPage = 15, array $filters = []);

    public function all(array $filters = []);

    public function show(int $id);

    public function store(array $data);

    public function update(int $id, array $data);

    public function delete(int $id): bool;

    public function listByStatus(string $status);
}
