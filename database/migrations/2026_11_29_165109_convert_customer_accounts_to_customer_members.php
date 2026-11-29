<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $customerAccounts = DB::table('users')
            ->whereIn('role', ['customer', 'costumer'])
            ->get(['id', 'name']);

        foreach ($customerAccounts as $customerAccount) {
            $profileExists = DB::table('pelanggan')
                ->where('user_id', $customerAccount->id)
                ->exists();

            if (! $profileExists) {
                DB::table('pelanggan')->insert([
                    'user_id' => $customerAccount->id,
                    'nama' => $customerAccount->name,
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        DB::table('users')
            ->whereIn('role', ['customer', 'costumer'])
            ->update(['role' => 'customer_member']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('role', 'customer_member')
            ->update(['role' => 'customer']);
    }
};
