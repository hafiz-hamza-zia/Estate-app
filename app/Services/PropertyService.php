<?php

namespace App\Services;

use App\Models\Property;
use App\Repositories\PropertyRepository;
use Illuminate\Support\Facades\Storage;

class PropertyService
{
    public function __construct(
        protected PropertyRepository $repository
    ) {}

    public function getProperties()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->repository->getAllForAdmin();
        }

        if ($user->isAgent()) {
            return $this->repository->getAllForAgent($user->id);
        }

        // User — sab properties dekhe (read only)
        return $this->repository->getAllForAdmin();
    }

    public function create(array $data): Property
    {
        $data['user_id'] = auth()->id();

        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('properties', 'public');
        }

        return $this->repository->create($data);
    }

    public function update(Property $property, array $data): Property
    {
        if (!auth()->user()->isAdmin() && $property->user_id !== auth()->id()) {
            abort(403, 'Access Denied');
        }

        if (isset($data['image'])) {
            if ($property->image) {
                Storage::disk('public')->delete($property->image);
            }
            $data['image'] = $data['image']->store('properties', 'public');
        }

        return $this->repository->update($property, $data);
    }

    public function delete(Property $property): void
    {
        if (!auth()->user()->isAdmin() && $property->user_id !== auth()->id()) {
            abort(403, 'Access Denied');
        }

        if ($property->image) {
            Storage::disk('public')->delete($property->image);
        }

        $this->repository->delete($property);
    }
}