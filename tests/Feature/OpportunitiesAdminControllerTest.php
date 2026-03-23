<?php

namespace Tests\Feature;

use App\Models\Opportunity;
use App\Models\RiskSnapshot;
use App\Models\CoveragePreference;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunitiesAdminControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Opportunity $opportunity;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();

        $riskSnapshot = RiskSnapshot::factory()->create();
        $coveragePreference = CoveragePreference::factory()->create();

        $this->opportunity = Opportunity::factory()->create([
            'risk_snapshot_id' => $riskSnapshot->id,
            'coverage_preference_id' => $coveragePreference->id,
            'status' => 'pending',
            'expires_at' => Carbon::now()->addHours(2),
        ]);
    }

    public function test_admin_can_view_opportunities(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.opportunities.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Opportunities/Admin')
            ->has('opportunities')
        );
    }

    public function test_admin_can_update_opportunity_expiration_date(): void
    {
        $newExpiresAt = Carbon::now()->addHours(5)->format('Y-m-d\TH:i');

        $response = $this->actingAs($this->admin)->put(
            route('admin.opportunities.update-expires-at', $this->opportunity),
            ['expires_at' => $newExpiresAt]
        );

        $response->assertSessionHas('message', 'Fecha de expiración actualizada.');
        $this->assertTrue($this->opportunity->fresh()->expires_at->isSameDay(Carbon::parse($newExpiresAt)));
    }

    public function test_admin_cannot_update_with_past_date(): void
    {
        $pastDate = Carbon::now()->subHours(1)->format('Y-m-d\TH:i');

        $response = $this->actingAs($this->admin)->put(
            route('admin.opportunities.update-expires-at', $this->opportunity),
            ['expires_at' => $pastDate]
        );

        $response->assertSessionHasErrors('expires_at');
    }

    public function test_admin_can_update_opportunity_status(): void
    {
        $response = $this->actingAs($this->admin)->put(
            route('admin.opportunities.update-status', $this->opportunity),
            ['status' => 'resolved']
        );

        $response->assertSessionHas('message', 'Estado actualizado.');
        $this->assertEquals('resolved', $this->opportunity->fresh()->status);
    }

    public function test_admin_can_dispatch_opportunity(): void
    {
        $response = $this->actingAs($this->admin)->post(
            route('admin.opportunities.dispatch', $this->opportunity),
            ['tier' => 1]
        );

        $response->assertSessionHas('message');
    }

    public function test_admin_cannot_dispatch_expired_opportunity(): void
    {
        $expiredOpportunity = Opportunity::factory()->create([
            'status' => 'pending',
            'expires_at' => Carbon::now()->subHours(1),
        ]);

        $response = $this->actingAs($this->admin)->post(
            route('admin.opportunities.dispatch', $expiredOpportunity),
            ['tier' => 1]
        );

        $response->assertSessionHas('error');
    }

    public function test_admin_can_dispatch_opportunity_now(): void
    {
        $response = $this->actingAs($this->admin)->post(
            route('admin.opportunities.dispatch-now', $this->opportunity)
        );

        $response->assertSessionHas('message');
    }
}
