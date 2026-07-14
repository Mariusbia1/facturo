<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompanySettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->firstOrFail();

        CompanySetting::factory()->for($user)->create([
            'company_name' => 'Biaou Studio',
            'email' => $user->email,
        ]);
    }
}
