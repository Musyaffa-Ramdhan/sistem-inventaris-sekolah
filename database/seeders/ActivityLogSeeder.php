<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->firstOrFail();
        $maya = User::where('email', 'maya@sekolah.test')->firstOrFail();
        $ratih = User::where('email', 'ratih@sekolah.test')->firstOrFail();

        $logs = [
            [
                'user_id' => $admin->id,
                'action' => 'create_item',
                'description' => 'Menambahkan barang Mikroskop Binokuler',
                'created_at' => Carbon::now()->subDays(31)->setTime(8, 10),
            ],
            [
                'user_id' => $maya->id,
                'action' => 'create_loan',
                'description' => 'Mengajukan peminjaman Mikroskop Binokuler',
                'created_at' => Carbon::now()->subDays(30)->setTime(9, 0),
            ],
            [
                'user_id' => $admin->id,
                'action' => 'return_item',
                'description' => 'Mengembalikan Mikroskop Binokuler oleh Maya',
                'created_at' => Carbon::now()->subDays(24)->setTime(15, 20),
            ],
            [
                'user_id' => $ratih->id,
                'action' => 'create_loan',
                'description' => 'Mengajukan peminjaman Proyektor Epson',
                'created_at' => Carbon::now()->subDays(20)->setTime(10, 0),
            ],
            [
                'user_id' => $admin->id,
                'action' => 'update_item',
                'description' => 'Mengubah barang Proyektor Epson',
                'created_at' => Carbon::now()->subDays(14)->setTime(11, 15),
            ],
            [
                'user_id' => $admin->id,
                'action' => 'delete_item',
                'description' => 'Menghapus barang Kursi Lipat (data lama)',
                'created_at' => Carbon::now()->subDays(10)->setTime(13, 40),
            ],
            [
                'user_id' => $admin->id,
                'action' => 'login',
                'description' => 'Administrator login ke sistem',
                'created_at' => Carbon::now()->subDay()->setTime(7, 45),
            ],
            [
                'user_id' => $admin->id,
                'action' => 'logout',
                'description' => 'Administrator logout dari sistem',
                'created_at' => Carbon::now()->subDay()->setTime(8, 20),
            ],
            [
                'user_id' => $maya->id,
                'action' => 'login',
                'description' => 'Maya login ke sistem',
                'created_at' => Carbon::now()->subDay()->setTime(9, 5),
            ],
        ];

        $rows = array_map(function (array $log) {
            return [
                'user_id' => $log['user_id'],
                'action' => $log['action'],
                'description' => $log['description'],
                'created_at' => $log['created_at'],
                'updated_at' => $log['created_at'],
            ];
        }, $logs);

        DB::table('activity_logs')->insert($rows);
    }
}
