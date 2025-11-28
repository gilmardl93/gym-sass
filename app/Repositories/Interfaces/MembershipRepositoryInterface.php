<?php
namespace App\Repositories\Interfaces;

interface MembershipRepositoryInterface
{
    public function paginate(array $params = []);
    public function listByStatus($status);
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id): bool;
}
