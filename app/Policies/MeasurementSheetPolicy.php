<?php

namespace App\Policies;

use App\Models\MeasurementSheet;
use App\Models\User;

class MeasurementSheetPolicy
{
    public function view(User $user, MeasurementSheet $sheet): bool
    {
        return $sheet->client->user_id === $user->id;
    }

    public function update(User $user, MeasurementSheet $sheet): bool
    {
        return $sheet->client->user_id === $user->id;
    }

    public function delete(User $user, MeasurementSheet $sheet): bool
    {
        return $sheet->client->user_id === $user->id;
    }
}