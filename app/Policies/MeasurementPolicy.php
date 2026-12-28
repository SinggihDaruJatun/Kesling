<?php

namespace App\Policies;

use App\Enums\{UserRole, WorkflowStatus};
use App\Models\{Measurement, User};

class MeasurementPolicy
{
    public function viewAny(User $u): bool { return true; }
    public function view(User $u, Measurement $m): bool { return true; }

    public function create(User $u): bool
    {
        return $u->hasRole(UserRole::Petugas, UserRole::Admin);
    }

    public function update(User $u, Measurement $m): bool
    {
        // Sementara: data verified tetap boleh diedit oleh Admin atau pemilik data
        return $u->role === UserRole::Admin || $m->user_id === $u->id;
    }

    public function delete(User $u, Measurement $m): bool
    {
        return $u->role === UserRole::Admin && $m->workflow_status !== WorkflowStatus::Verified;
    }

    /** Admin (super user) bisa verifikasi semua data submitted; Verifikator tidak boleh verifikasi datanya sendiri. */
    public function verify(User $u, Measurement $m): bool
    {
        if ($m->workflow_status !== WorkflowStatus::Submitted) {
            return false;
        }
        if ($u->role === UserRole::Admin) {
            return true;
        }
        return $u->role === UserRole::Verifikator && $m->user_id !== $u->id;
    }
}
