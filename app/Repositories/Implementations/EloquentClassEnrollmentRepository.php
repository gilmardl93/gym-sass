<?php
namespace App\Repositories\Implementations;

use App\Models\ClassEnrollment;
use App\Repositories\Interfaces\ClassEnrollmentRepositoryInterface;

class EloquentClassEnrollmentRepository implements ClassEnrollmentRepositoryInterface
{
    public function all(array $filters = [])
    {
        $query = ClassEnrollment::with(['customer','classSchedule','classSchedule.gymClass']);
        $this->applyFilters($query, $filters);
        return $query->get();
    }

    public function paginate(int $perPage = 15, array $filters = [])
    {
        $query = ClassEnrollment::with(['customer','classSchedule','classSchedule.gymClass']);
        if (!empty($filters)) {
            $this->applyFilters($query, $filters);
        }
        return $query->paginate($perPage);
    }

    public function find(int $id)
    {
        return ClassEnrollment::with(['customer','classSchedule','classSchedule.gymClass'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return ClassEnrollment::create($data);
    }

    public function update(int $id, array $data)
    {
        $model = ClassEnrollment::findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete(int $id): bool
    {
        $model = ClassEnrollment::findOrFail($id);
        return $model->delete();
    }

    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (!empty($filters['class_schedule_id'])) {
            $query->where('class_schedule_id', $filters['class_schedule_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('enrollment_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('enrollment_date', '<=', $filters['date_to']);
        }
    }
}
