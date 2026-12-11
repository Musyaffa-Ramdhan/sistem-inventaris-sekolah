<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $maya = User::where('email', 'maya@sekolah.test')->firstOrFail();
        $ratih = User::where('email', 'ratih@sekolah.test')->firstOrFail();

        $loans = [
            [
                'user' => $maya,
                'item_code' => 'LAB-001',
                'quantity' => 1,
                'loan_date' => now()->subDays(30)->toDateString(),
                'due_date' => now()->subDays(23)->toDateString(),
                'status' => 'dipinjam',
            ],
            [
                'user' => $maya,
                'item_code' => 'OLR-001',
                'quantity' => 2,
                'loan_date' => now()->subDays(25)->toDateString(),
                'due_date' => now()->subDays(18)->toDateString(),
                'status' => 'dipinjam',
            ],
            [
                'user' => $ratih,
                'item_code' => 'ELK-001',
                'quantity' => 1,
                'loan_date' => now()->subDays(20)->toDateString(),
                'due_date' => now()->subDays(10)->toDateString(),
                'status' => 'dipinjam',
            ],
            [
                'user' => $ratih,
                'item_code' => 'ELK-002',
                'quantity' => 1,
                'loan_date' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(5)->toDateString(),
                'status' => 'dipinjam',
            ],
            [
                'user' => $maya,
                'item_code' => 'OLR-002',
                'quantity' => 2,
                'loan_date' => now()->subDays(10)->toDateString(),
                'due_date' => now()->subDays(3)->toDateString(),
                'status' => 'terlambat',
            ],
            [
                'user' => $maya,
                'item_code' => 'OLR-003',
                'quantity' => 1,
                'loan_date' => now()->subDay()->toDateString(),
                'due_date' => now()->addDays(6)->toDateString(),
                'status' => 'dipinjam',
            ],
        ];

        foreach ($loans as $data) {
            $item = Item::where('code', $data['item_code'])->firstOrFail();

            $loan = Loan::updateOrCreate(
                [
                    'user_id' => $data['user']->id,
                    'item_id' => $item->id,
                    'loan_date' => $data['loan_date'],
                ],
                [
                    'quantity' => $data['quantity'],
                    'due_date' => $data['due_date'],
                    'status' => $data['status'],
                ]
            );

            if ($loan->wasRecentlyCreated) {
                $item->decrement('stock', $data['quantity']);
            }
        }
    }
}
