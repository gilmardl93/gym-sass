<?php
namespace App\Services\Interfaces;

interface MembershipServiceInterface
{
    public function list(array $params = []);
    public function listByStatus($status);
    public function show(int $id);
    public function store(array $data);
    public function update(int $id, array $data);
    public function delete(int $id): bool;
}
