<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\MemberStatus;
use App\Models\User;
use App\Models\UserSession;
use App\Services\ActivityLogger;
use App\Services\RoleService;
use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ActivityLogSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['view_activity_logs', 'export_activity_logs', 'manage_user_sessions', 'manage_members'] as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $pengurus = Role::firstOrCreate(['name' => 'Pengurus Biasa', 'guard_name' => 'web']);
        $pengurus->syncPermissions(['manage_members']);
    }

    public function test_login_and_logout_are_logged_with_session_tracking(): void
    {
        $user = User::factory()->create([
            'name'      => 'Admin COS',
            'email'     => 'admin@cos.test',
            'password'  => bcrypt('secret123'),
            'is_active' => true,
        ]);
        $user->assignRole('Super Admin');

        $response = $this->post('/login', [
            'email'    => 'admin@cos.test',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);

        $loginLog = ActivityLog::where('action', 'LOGIN')->where('user_id', $user->id)->first();
        $this->assertNotNull($loginLog);
        $this->assertEquals('Autentikasi', $loginLog->module);
        $this->assertEquals('Success', $loginLog->status);
        $this->assertTrue($loginLog->verifyIntegrity());

        $session = UserSession::where('user_id', $user->id)->first();
        $this->assertNotNull($session);
        $this->assertEquals('active', $session->status);

        // Logout
        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect(route('login'));

        $logoutLog = ActivityLog::where('action', 'LOGOUT')->where('user_id', $user->id)->first();
        $this->assertNotNull($logoutLog);
        $this->assertEquals('logged_out', $session->fresh()->status);
        $this->assertNotNull($session->fresh()->logout_at);
    }

    public function test_failed_login_and_inactive_user_login_are_logged(): void
    {
        $inactive = User::factory()->create([
            'name'      => 'User Nonaktif',
            'email'     => 'inactive@cos.test',
            'password'  => bcrypt('secret123'),
            'is_active' => false,
        ]);

        // Wrong password
        $this->post('/login', [
            'email'    => 'wrong@cos.test',
            'password' => 'badpass',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'LOGIN_FAILED',
            'status' => 'Failed',
        ]);

        // Inactive user
        $this->post('/login', [
            'email'    => 'inactive@cos.test',
            'password' => 'secret123',
        ]);

        $this->assertGuest();
        $this->assertDatabaseHas('activity_logs', [
            'action'  => 'LOGIN_FAILED',
            'user_id' => $inactive->id,
            'status'  => 'Failed',
        ]);
        $this->assertEquals(0, UserSession::where('user_id', $inactive->id)->count());
    }

    public function test_model_crud_logs_before_and_after_diff_automatically(): void
    {
        $admin = User::factory()->create(['name' => 'Admin COS', 'is_active' => true]);
        $admin->assignRole('Super Admin');
        $this->actingAs($admin);

        $status = MemberStatus::create(['name' => 'Anggota Aktif', 'slug' => 'aktif']);

        $member = Member::create([
            'name'      => 'Andi',
            'nim'       => '123456',
            'email'     => 'andi@cos.test',
            'status_id' => $status->id,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action'       => 'CREATE',
            'module'       => 'Anggota',
            'subject_type' => Member::class,
            'subject_id'   => (string) $member->id,
        ]);

        // Update only name
        $member->update(['name' => 'Andi Pratama']);

        $updateLog = ActivityLog::where('action', 'UPDATE')
            ->where('subject_type', Member::class)
            ->where('subject_id', (string) $member->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($updateLog);
        $this->assertEquals(['name' => 'Andi'], $updateLog->old_values);
        $this->assertEquals(['name' => 'Andi Pratama'], $updateLog->new_values);
        $this->assertStringContainsString('Andi', $updateLog->description);
        $this->assertStringContainsString('Andi Pratama', $updateLog->description);

        // Delete
        $memberId = $member->id;
        $member->delete();

        $this->assertDatabaseHas('activity_logs', [
            'action'       => 'DELETE',
            'module'       => 'Anggota',
            'subject_type' => Member::class,
            'subject_id'   => (string) $memberId,
        ]);
    }

    public function test_sensitive_data_is_never_logged_and_append_only_is_enforced(): void
    {
        $admin = User::factory()->create(['name' => 'Super Admin', 'is_active' => true]);
        $admin->assignRole('Super Admin');
        $this->actingAs($admin);

        $userService = app(UserService::class);
        $created = $userService->store([
            'name'      => 'Budi',
            'email'     => 'budi@cos.test',
            'password'  => 'SuperSecretPassword123!',
            'is_active' => true,
            'roles'     => ['Pengurus Biasa'],
        ]);

        $log = ActivityLog::where('subject_type', User::class)
            ->where('subject_id', (string) $created->id)
            ->where('action', 'CREATE')
            ->first();

        $this->assertNotNull($log);
        $json = json_encode($log->new_values);
        $this->assertStringNotContainsString('SuperSecretPassword123!', $json);
        $this->assertTrue($log->verifyIntegrity());

        $this->expectException(RuntimeException::class);
        $log->update(['description' => 'Tampered']);
    }

    public function test_role_and_permission_changes_are_logged(): void
    {
        $admin = User::factory()->create(['name' => 'Super Admin', 'is_active' => true]);
        $admin->assignRole('Super Admin');
        $this->actingAs($admin);

        $role = Role::where('name', 'Pengurus Biasa')->first();
        app(RoleService::class)->update($role, [
            'name'        => 'Pengurus Biasa',
            'permissions' => ['manage_members', 'view_activity_logs'],
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action'       => 'PERMISSION_CHANGE',
            'module'       => 'Hak Akses',
            'subject_type' => Role::class,
            'subject_id'   => (string) $role->id,
        ]);
    }

    public function test_authorization_blocks_unauthorized_users_and_allows_super_admin_with_exports(): void
    {
        $pengurus = User::factory()->create(['name' => 'Pengurus', 'is_active' => true]);
        $pengurus->assignRole('Pengurus Biasa');

        $this->actingAs($pengurus)
            ->get(route('admin.activity-logs.index'))
            ->assertStatus(403);

        $this->assertDatabaseHas('activity_logs', [
            'action'  => 'UNAUTHORIZED_ACCESS',
            'user_id' => $pengurus->id,
            'status'  => 'Failed',
        ]);

        $admin = User::factory()->create(['name' => 'Super Admin', 'is_active' => true]);
        $admin->assignRole('Super Admin');

        $this->actingAs($admin)->get(route('admin.activity-logs.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.activity-logs.timeline'))->assertOk();
        $this->actingAs($admin)->get(route('admin.activity-logs.sessions'))->assertOk();

        // Exports
        $this->actingAs($admin)->get(route('admin.activity-logs.export', ['format' => 'csv']))->assertOk();
        $this->actingAs($admin)->get(route('admin.activity-logs.export', ['format' => 'excel']))->assertOk();
        $this->actingAs($admin)->get(route('admin.activity-logs.export', ['format' => 'pdf']))->assertOk();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'EXPORT',
            'module' => 'Audit Trail',
        ]);
    }
}
