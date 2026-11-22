<?php

namespace Tests\Feature;

use App\Filament\Resources\Residents\Pages\ViewResident;
use App\Models\AuditLog;
use App\Models\BarangayEmployee;
use App\Models\Resident;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ResidentPasswordManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_admin_can_change_password_without_changing_resident_details(): void
    {
        $admin = BarangayEmployee::factory()->admin()->create();
        $resident = Resident::factory()->create(['password' => 'old-password', 'remember_token' => 'old-token']);
        $original = $resident->refresh()->getAttributes();
        $this->actingAs($admin, 'employee');

        $this->get('/admin/residents/'.$resident->id)->assertOk()->assertSee('Change password');
        Livewire::test(ViewResident::class, ['record' => $resident->id])
            ->mountAction('changePassword')
            ->assertActionDataSet(['password' => null, 'password_confirmation' => null])
            ->fillForm(['password' => 'replacement-password', 'password_confirmation' => 'replacement-password'])
            ->callMountedAction()
            ->assertHasNoActionErrors()
            ->assertNotified('Resident password updated');

        $resident->refresh();
        $this->assertTrue(Hash::check('replacement-password', $resident->password));
        $this->assertNotSame('replacement-password', $resident->password);
        $this->assertNotSame($original['remember_token'], $resident->remember_token);
        $this->assertSame(
            array_diff_key($original, array_flip(['password', 'remember_token', 'updated_at'])),
            array_diff_key($resident->getAttributes(), array_flip(['password', 'remember_token', 'updated_at'])),
        );
        $this->assertFalse(Auth::guard('resident')->validate(['email' => $resident->email, 'password' => 'old-password']));
        $this->assertTrue(Auth::guard('resident')->validate(['email' => $resident->email, 'password' => 'replacement-password']));
        $this->assertDatabaseHas('audit_logs', [
            'staff_id' => $admin->id, 'table_affected' => 'residents', 'record_id' => $resident->id, 'action' => 'updated',
        ]);
        $this->assertStringNotContainsString('replacement-password', AuditLog::all()->toJson());
        $this->assertStringNotContainsString($resident->password, AuditLog::all()->toJson());
    }

    #[TestWith(['', '', 'required'])]
    #[TestWith(['short', 'short', 'min'])]
    #[TestWith(['replacement-password', 'different-password', 'confirmed'])]
    public function test_invalid_passwords_leave_credentials_unchanged(string $password, string $confirmation, string $rule): void
    {
        $admin = BarangayEmployee::factory()->admin()->create();
        $resident = Resident::factory()->create(['remember_token' => 'old-token']);
        $hash = $resident->password;
        $this->actingAs($admin, 'employee');

        Livewire::test(ViewResident::class, ['record' => $resident->id])
            ->callAction('changePassword', data: ['password' => $password, 'password_confirmation' => $confirmation])
            ->assertHasActionErrors(['password' => $rule]);

        $this->assertSame($hash, $resident->fresh()->password);
        $this->assertSame('old-token', $resident->fresh()->remember_token);
        $this->assertDatabaseMissing('audit_logs', ['table_affected' => 'residents', 'record_id' => $resident->id, 'action' => 'updated']);
    }

    public function test_staff_cannot_view_resident_details_or_change_passwords(): void
    {
        $staff = BarangayEmployee::factory()->create();
        $resident = Resident::factory()->create();
        $this->actingAs($staff, 'employee');

        $this->assertFalse(Gate::forUser($staff)->allows('changePassword', $resident));
        $this->get('/admin/residents/'.$resident->id)->assertForbidden();
        Livewire::test(ViewResident::class, ['record' => $resident->id])->assertForbidden();
    }

    public function test_a_mounted_password_action_cannot_be_submitted_after_losing_admin_access(): void
    {
        $admin = BarangayEmployee::factory()->admin()->create();
        $resident = Resident::factory()->create();
        $hash = $resident->password;
        $this->actingAs($admin, 'employee');

        $page = Livewire::test(ViewResident::class, ['record' => $resident->id])
            ->mountAction('changePassword')
            ->fillForm(['password' => 'replacement-password', 'password_confirmation' => 'replacement-password']);
        $admin->update(['role' => 'staff']);
        $page->call('callMountedAction')->assertForbidden();

        $this->assertSame($hash, $resident->fresh()->password);
    }
}
