<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExpenseController extends Controller
{
    public function index()
    {
        $query = Expense::with(['user', 'category']);
        
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        if (request()->has('all') || request()->query('paginate') === 'false') {
            return ExpenseResource::collection($query->get());
        }

        return ExpenseResource::collection($query->paginate(15));
    }

    public function store(StoreExpenseRequest $request)
    {
        $data = $request->validated();
        if (!isset($data['user_id'])) {
            $data['user_id'] = auth()->id();
        }
        if (!isset($data['expense_date'])) {
            $data['expense_date'] = now()->toDateString();
        }

        $expense = Expense::create($data);
        $expense->load(['user', 'category']);

        Cache::forget('total_expenses');
        Cache::forget('categories_all');
        Cache::forget('categories_all_flat');

        return new ExpenseResource($expense);
    }

    public function show(Expense $expense)
    {
        if (auth()->user()->role !== 'admin' && $expense->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $expense->load(['user', 'category']);
        return new ExpenseResource($expense);
    }

    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        if (auth()->user()->role !== 'admin' && $expense->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $expense->update($request->validated());
        $expense->load(['user', 'category']);

        Cache::forget('categories_all');
        Cache::forget('categories_all_flat');

        return new ExpenseResource($expense);
    }

    public function destroy(Expense $expense)
    {
        if (auth()->user()->role !== 'admin' && $expense->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $expense->delete();

        Cache::forget('total_expenses');
        Cache::forget('categories_all');
        Cache::forget('categories_all_flat');

        return response()->noContent();
    }

    public function summary(Request $request)
    {
        $userId = auth()->id();
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);

        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        $isSqlite = $driver === 'sqlite';

        $yearExpr = $isSqlite ? "CAST(strftime('%Y', COALESCE(expenses.expense_date, expenses.created_at)) AS INTEGER)" : "YEAR(COALESCE(expenses.expense_date, expenses.created_at))";
        $monthExpr = $isSqlite ? "CAST(strftime('%m', COALESCE(expenses.expense_date, expenses.created_at)) AS INTEGER)" : "MONTH(COALESCE(expenses.expense_date, expenses.created_at))";
        $dayExpr = $isSqlite ? "CAST(strftime('%d', COALESCE(expenses.expense_date, expenses.created_at)) AS INTEGER)" : "DAY(COALESCE(expenses.expense_date, expenses.created_at))";
        $dateExpr = $isSqlite ? "strftime('%Y-%m-%d', COALESCE(expenses.expense_date, expenses.created_at))" : "DATE(COALESCE(expenses.expense_date, expenses.created_at))";

        $today = now()->toDateString();
        $dailyTotal = (float) Expense::where('user_id', $userId)
            ->whereRaw("{$dateExpr} = ?", [$today])
            ->sum('amount');

        $monthlyTotal = (float) Expense::where('user_id', $userId)
            ->whereRaw("{$yearExpr} = ? AND {$monthExpr} = ?", [$year, $month])
            ->sum('amount');

        $yearlyTotal = (float) Expense::where('user_id', $userId)
            ->whereRaw("{$yearExpr} = ?", [$year])
            ->sum('amount');

        // 12 month yearly breakdown
        $monthlyData = Expense::where('user_id', $userId)
            ->whereRaw("{$yearExpr} = ?", [$year])
            ->selectRaw("{$monthExpr} as month, SUM(amount) as total")
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $yearlyBreakdown = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthName = \Carbon\Carbon::create()->month($m)->format('M');
            $yearlyBreakdown[] = [
                'month_name' => $monthName,
                'total' => (float) ($monthlyData[$m] ?? 0.0),
            ];
        }

        // Daily breakdown for the selected month/year
        $startDate = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
        $daysInMonth = $startDate->daysInMonth;
        
        $dailyData = Expense::where('user_id', $userId)
            ->whereRaw("{$yearExpr} = ? AND {$monthExpr} = ?", [$year, $month])
            ->selectRaw("{$dayExpr} as day, SUM(amount) as total")
            ->groupBy('day')
            ->pluck('total', 'day')
            ->toArray();

        $dailyBreakdown = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateString = \Carbon\Carbon::create($year, $month, $d)->toDateString();
            $dailyBreakdown[] = [
                'day' => $dateString,
                'total' => (float) ($dailyData[$d] ?? 0.0),
            ];
        }

        // Category breakdown for the selected month/year
        $categoryBreakdown = Expense::where('user_id', $userId)
            ->whereRaw("{$yearExpr} = ? AND {$monthExpr} = ?", [$year, $month])
            ->join('categories', 'expenses.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category_name, SUM(expenses.amount) as total')
            ->groupBy('categories.id', 'categories.name')
            ->get()
            ->map(fn($row) => [
                'category_name' => $row->category_name,
                'total' => (float) $row->total,
            ])
            ->toArray();

        // Available years
        $years = Expense::where('user_id', $userId)
            ->selectRaw("{$yearExpr} as year")
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        if (empty($years)) {
            $years = [now()->year];
        }

        return response()->json([
            'daily_total' => $dailyTotal,
            'monthly_total' => $monthlyTotal,
            'yearly_total' => $yearlyTotal,
            'daily_breakdown' => $dailyBreakdown,
            'category_breakdown' => $categoryBreakdown,
            'yearly_breakdown' => $yearlyBreakdown,
            'available_years' => $years,
        ]);
    }

    public function adminStats()
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json([
            'total_users' => \App\Models\User::count(),
            'total_expenses' => \App\Models\Expense::count(),
            'total_categories' => \App\Models\Category::count(),
        ]);
    }
}
