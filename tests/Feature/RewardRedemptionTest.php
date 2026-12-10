<?php

namespace Tests\Feature;

use App\Models\Reward;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RewardRedemptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_poin_kurang_ditolak(): void
    {
        $user = User::factory()->create(['green_points' => 10]);
        $reward = Reward::create(['name' => 'Tote Bag', 'points_cost' => 100, 'stock' => 5]);

        $this->actingAs($user)->post(route('rewards.redeem', $reward))
            ->assertSessionHas('error');

        $this->assertSame(5, $reward->fresh()->stock);
        $this->assertSame(10, $user->fresh()->green_points);
    }

    public function test_tukar_reward_berhasil(): void
    {
        $user = User::factory()->create(['green_points' => 150]);
        $reward = Reward::create(['name' => 'Tote Bag', 'points_cost' => 100, 'stock' => 5]);

        $this->actingAs($user)->post(route('rewards.redeem', $reward))
            ->assertSessionHas('success');

        $this->assertSame(4, $reward->fresh()->stock);
        $this->assertSame(50, $user->fresh()->green_points);
    }
}