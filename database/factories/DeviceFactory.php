<?php

namespace Database\Factories;

use App\Enums\DeviceStatus;
use App\Models\Classroom;
use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Device>
 */
class DeviceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => (string) Str::uuid(),
            'name' => 'PC-'.Str::upper(fake()->bothify('LAB##-??')),
            'hostname' => fake()->optional()->domainWord(),
            'ip_address' => fake()->optional()->localIpv4(),
            'classroom_id' => Classroom::factory(),
            'status' => DeviceStatus::Approved,
            'token_prefix' => Str::lower(Str::random(8)),
            'last_seen_at' => now(),
            'agent_version' => '0.1.0',
            'os_version' => 'Windows 11 Pro 24H2',
            'approved_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DeviceStatus::Pending,
            'approved_at' => null,
        ]);
    }

    public function disabled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DeviceStatus::Disabled,
        ]);
    }

    public function offline(): static
    {
        return $this->state(fn (array $attributes) => [
            'last_seen_at' => now()->subMinutes(10),
        ]);
    }
}
