<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Loan;
use App\Models\ReturnLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReturnLogSeeder extends Seeder
{
    public function run(): void
    {
        $returns = [
            [
                'user_email' => 'maya@sekolah.test',
                'item_code' => 'LAB-001',
                'returned_at' => now()->subDays(24)->toDateString(),
                'condition' => 'baik',
                'notes' => 'Dikembalikan tepat waktu',
            ],
            [
                'user_email' => 'maya@sekolah.test',
                'item_code' => 'OLR-001',
                'returned_at' => now()->subDays(19)->toDateString(),
                'condition' => 'baik',
                'notes' => 'Kondisi bagus',
            ],
            [
                'user_email' => 'ratih@sekolah.test',
                'item_code' => 'ELK-001',
                'returned_at' => now()->subDays(14)->toDateString(),
                'condition' => 'rusak ringan',
                'notes' => 'Ada goresan kecil',
            ],
        ];

        foreach ($returns as $data) {
            $user = \App\Models\User::where('email', $data['user_email'])->firstOrFail();
            $item = Item::where('code', $data['item_code'])->firstOrFail();
            $loan = Loan::where('user_id', $user->id)
                ->where('item_id', $item->id)
                ->where('status', 'dipinjam')
                ->latest('id')
                ->firstOrFail();

            if ($loan->returnLog()->withTrashed()->exists()) {
                continue;
            }

            DB::transaction(function () use ($loan, $item, $data) {
                $loan->update(['status' => 'dikembalikan']);

                ReturnLog::create([
                    'loan_id' => $loan->id,
                    'returned_at' => $data['returned_at'],
                    'condition_on_return' => $data['condition'],
                    'notes' => $data['notes'],
                ]);

                $item->increment('stock', $loan->quantity);

                if ($data['condition'] !== 'baik') {
                    $item->update(['condition' => $data['condition']]);
                }
            });
        }
    }
}
