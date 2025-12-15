<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bookings')->insert([
            [
                'customer_name' => 'Juan Dela Cruz',
                'booking_date'  => Carbon::now()->addDays(1)->toDateString(),
                'status'        => 'pending',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'customer_name' => 'Maria Santos',
                'booking_date'  => Carbon::now()->addDays(2)->toDateString(),
                'status'        => 'confirmed',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'customer_name' => 'Pedro Reyes',
                'booking_date'  => Carbon::now()->addDays(3)->toDateString(),
                'status'        => 'cancelled',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'customer_name' => 'Ana Lopez',
                'booking_date'  => Carbon::now()->addDays(4)->toDateString(),
                'status'        => 'pending',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'customer_name' => 'Carlos Mendoza',
                'booking_date'  => Carbon::now()->addDays(5)->toDateString(),
                'status'        => 'confirmed',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'customer_name' => 'Sofia Ramos',
                'booking_date'  => Carbon::now()->addDays(6)->toDateString(),
                'status'        => 'pending',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'customer_name' => 'Daniel Cruz',
                'booking_date'  => Carbon::now()->addDays(7)->toDateString(),
                'status'        => 'confirmed',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'customer_name' => 'Liza Fernandez',
                'booking_date'  => Carbon::now()->addDays(8)->toDateString(),
                'status'        => 'pending',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'customer_name' => 'Mark Villanueva',
                'booking_date'  => Carbon::now()->addDays(9)->toDateString(),
                'status'        => 'cancelled',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'customer_name' => 'Grace Navarro',
                'booking_date'  => Carbon::now()->addDays(10)->toDateString(),
                'status'        => 'confirmed',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}
