<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Workspace\Models\Project;
use App\Modules\Workspace\Models\Workspace;
use App\Modules\Workspace\Models\WorkspaceMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspaceRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_retrieve_owned_workspaces(): void
    {
        $user = User::factory()->create();

        $workspace = Workspace::create([
            'name' => 'TraceForge Development',
            'slug' => 'traceforge-development',
            'owner_id' => $user->id,
        ]);

        $this->assertTrue(
            $user->ownedWorkspaces->contains('id', $workspace->id)
        );
    }

    public function test_user_can_retrieve_workspace_memberships(): void
    {
        $user = User::factory()->create();

        $workspace = Workspace::create([
            'name' => 'Team Workspace',
            'slug' => 'team-workspace',
            'owner_id' => $user->id,
        ]);

        $membership = WorkspaceMember::create([
            'workspace_id' => $workspace->id,
            'user_id' => $user->id,
            'role' => 'owner',
        ]);

        $this->assertTrue(
            $user->workspaceMemberships->contains('id', $membership->id)
        );
    }

    public function test_user_can_retrieve_created_projects(): void
    {
        $user = User::factory()->create();

        $workspace = Workspace::create([
            'name' => 'Project Workspace',
            'slug' => 'project-workspace',
            'owner_id' => $user->id,
        ]);

        $project = Project::create([
            'workspace_id' => $workspace->id,
            'name' => 'Customer Data Pipeline',
            'slug' => 'customer-data-pipeline',
            'status' => 'active',
            'created_by' => $user->id,
        ]);

        $this->assertTrue(
            $user->createdProjects->contains('id', $project->id)
        );
    }

    public function test_workspace_can_retrieve_owner_members_and_projects(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();

        $workspace = Workspace::create([
            'name' => 'Engineering Workspace',
            'slug' => 'engineering-workspace',
            'owner_id' => $owner->id,
        ]);

        $membership = WorkspaceMember::create([
            'workspace_id' => $workspace->id,
            'user_id' => $member->id,
            'role' => 'member',
        ]);

        $project = Project::create([
            'workspace_id' => $workspace->id,
            'name' => 'Data Pipeline',
            'slug' => 'data-pipeline',
            'status' => 'active',
            'created_by' => $owner->id,
        ]);

        $this->assertTrue($workspace->owner->is($owner));
        $this->assertTrue(
            $workspace->members->contains('id', $membership->id)
        );
        $this->assertTrue(
            $workspace->projects->contains('id', $project->id)
        );
    }

    public function test_project_can_retrieve_workspace_and_creator(): void
    {
        $user = User::factory()->create();

        $workspace = Workspace::create([
            'name' => 'Analytics Workspace',
            'slug' => 'analytics-workspace',
            'owner_id' => $user->id,
        ]);

        $project = Project::create([
            'workspace_id' => $workspace->id,
            'name' => 'Sales Analytics',
            'slug' => 'sales-analytics',
            'status' => 'active',
            'created_by' => $user->id,
        ]);

        $this->assertTrue($project->workspace->is($workspace));
        $this->assertTrue($project->creator->is($user));
    }
}
