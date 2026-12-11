<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        Loan::syncOverdueStatuses();

        $user = $request->user();

        $totalItems = 0;
        $totalStock = 0;
        $activeLoans = 0;
        $overdueLoans = 0;
        $topItems = collect();
        $topUsers = collect();
        $myActiveLoans = 0;
        $myOverdueLoans = 0;
        $myReturnedLoans = 0;
        $availableItems = 0;

        if ($user->isAdmin()) {
            $totalItems = Item::count();
            $totalStock = Item::sum('stock');
            $activeLoans = Loan::where('status', 'dipinjam')->count();
            $overdueLoans = Loan::where('status', 'terlambat')->count();

            $topItems = Item::query()
                ->withSum('loans as total_quantity', 'quantity')
                ->whereHas('loans')
                ->orderByDesc('total_quantity')
                ->orderBy('name')
                ->limit(5)
                ->get();

            $topUsers = User::query()
                ->withCount('loans as total_loans')
                ->whereHas('loans')
                ->orderByDesc('total_loans')
                ->orderBy('name')
                ->limit(5)
                ->get();
        } else {
            $myOverdueLoans = Loan::query()
                ->where('user_id', $user->id)
                ->where('status', 'terlambat')
                ->count();

            $myReturnedLoans = Loan::query()
                ->where('user_id', $user->id)
                ->where('status', 'dikembalikan')
                ->count();

            $myActiveLoans = Loan::query()
                ->where('user_id', $user->id)
                ->whereIn('status', ['dipinjam', 'terlambat'])
                ->count();

            $availableItems = Item::query()
                ->where('stock', '>', 0)
                ->count();
        }

        $myLoans = Loan::query()
            ->with('item')
            ->where('user_id', $user->id)
            ->orderByDesc('loan_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'totalStock',
            'activeLoans',
            'overdueLoans',
            'topItems',
            'topUsers',
            'myLoans',
            'myActiveLoans',
            'myOverdueLoans',
            'myReturnedLoans',
            'availableItems',
        ));
    }
}
