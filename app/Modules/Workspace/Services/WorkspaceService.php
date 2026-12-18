<?php

namespace App\Modules\Workspace\Services;

use App\Models\User;
use App\Modules\Workspace\Models\Workspace;
use App\Modules\Workspace\Models\WorkspaceMember;
use Illuminate\Support\Facades\DB;

class WorkspaceService
{
    public function create(array $data, User $owner): Workspace
    {
        return DB::transaction(function () use ($data, $owner) {
            $workspace = Workspace::create([
                ...$data,
                'owner_id' => $owner->id,
            ]);

            WorkspaceMember::create([
                'workspace_id' => $workspace->id,
                'user_id' => $owner->id,
                'role' => 'owner',
            ]);

            return $workspace;
        });
    }
}
