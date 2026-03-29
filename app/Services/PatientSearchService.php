<?php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class PatientSearchService
{
    /**
     * Search and filter patients with pagination.
     */
    public function search(?string $query = null, ?string $barangay = null, ?string $sex = null, int $perPage = 15): LengthAwarePaginator
    {
        return Patient::query()
            ->when($query, function (Builder $q) use ($query) {
                $q->where(function (Builder $q2) use ($query) {
                    $q2->where('first_name', 'ilike', "%{$query}%")
                       ->orWhere('last_name', 'ilike', "%{$query}%")
                       ->orWhere('patient_id_number', 'ilike', "%{$query}%")
                       ->orWhere('phone', 'ilike', "%{$query}%");
                });
            })
            ->when($barangay, fn(Builder $q) => $q->where('barangay', $barangay))
            ->when($sex, fn(Builder $q) => $q->where('sex', $sex))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}
