<?php

use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

it('searches ordinary users when that result type is selected', function () {
    $viewer = User::factory()->create(['role' => 'customer']);
    User::factory()->create([
        'name' => 'Ordinary Search Result',
        'username' => 'ordinary_result',
        'role' => 'customer',
    ]);

    $this->actingAs($viewer)
        ->get(route('search', ['q' => 'ordinary_result', 'type' => 'customer']))
        ->assertOk()
        ->assertSee('Ordinary Search Result')
        ->assertSee('@ordinary_result');
});

it('returns hotels and ordinary users when both result types are selected', function () {
    $viewer = User::factory()->create(['role' => 'customer']);
    User::factory()->create(['name' => 'All Types Customer', 'role' => 'customer']);
    $hotel = User::factory()->create(['name' => 'All Types Hotel', 'role' => 'hotel']);
    $hotel->hotel()->create(['city' => 'Tehran']);

    $this->actingAs($viewer)
        ->get(route('search', ['q' => 'All Types', 'type' => 'all']))
        ->assertOk()
        ->assertSee('All Types Customer')
        ->assertSee('All Types Hotel');
});

it('filters hotels by the selected minimum star rating', function () {
    $viewer = User::factory()->create(['role' => 'customer']);
    $threeStarHotel = User::factory()->create(['name' => 'Star Filter Hotel Three', 'role' => 'hotel']);
    $fiveStarHotel = User::factory()->create(['name' => 'Star Filter Hotel Five', 'role' => 'hotel']);
    $threeStarHotel->hotel()->create(['city' => 'Tehran', 'star_rating' => 3]);
    $fiveStarHotel->hotel()->create(['city' => 'Tehran', 'star_rating' => 5]);

    $this->actingAs($viewer)
        ->get(route('search', ['q' => 'Star Filter Hotel', 'type' => 'hotel', 'stars' => 4]))
        ->assertOk()
        ->assertSee('Star Filter Hotel Five')
        ->assertDontSee('Star Filter Hotel Three');
});

it('filters out profiles below the selected follower threshold', function () {
    $viewer = User::factory()->create(['role' => 'customer']);
    $profile = User::factory()->create(['name' => 'Follower Threshold Profile', 'role' => 'customer']);
    $follower = User::factory()->create(['role' => 'hotel']);
    $follower->following()->attach($profile->id);

    $this->actingAs($viewer)
        ->get(route('search', ['q' => 'Follower Threshold Profile', 'followers' => 1000]))
        ->assertOk()
        ->assertDontSee('Follower Threshold Profile');
});
