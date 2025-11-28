<?php
namespace App\Services\Interfaces;

interface ClassScheduleServiceInterface
{
    public function list(array $params = []);
    public function show(int $id);
    public function store(array $data);
    public function update(int $id, array $data);
    public function delete(int $id): bool;
}
