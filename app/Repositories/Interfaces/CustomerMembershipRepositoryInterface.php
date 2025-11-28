<?php
namespace App\Repositories\Interfaces;

interface CustomerMembershipRepositoryInterface
{
    public function all(array $filters = []);

    public function paginate(int $perPage = 15, array $filters = []);

    public function find(int $id);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id): bool;

    public function listByStatus(string $status);
}
