<?php

namespace App\Repositories;

use App\Models\Property;

class PropertyRepository
{
    public function getAllForAdmin()
    {
        return Property::with('user')->latest()->paginate(10);
    }

    public function getAllForAgent(int $userId)
    {
        return Property::with('user')
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);
    }

    public function findById(int $id): Property
    {
        return Property::findOrFail($id);
    }

    public function create(array $data): Property
    {
        return Property::create($data);
    }

    public function update(Property $property, array $data): Property
    {
        $property->update($data);
        return $property;
    }

    public function delete(Property $property): void
    {
        $property->delete();
    }
}