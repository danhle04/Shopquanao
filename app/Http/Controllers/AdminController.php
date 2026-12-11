<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_if(! auth()->check(), 403, 'Vui lòng đăng nhập bằng tài khoản Admin để truy cập trang này.');
        abort_if(auth()->user()->role !== 'Admin', 403);
    }

    public function dashboard(Request $request)
    {
        $this->ensureAdmin();

        $fromDate = $request->filled('from_date')
            ? Carbon::parse($request->from_date)->startOfDay()
            : now()->subDays(6)->startOfDay();

        $toDate = $request->filled('to_date')
            ? Carbon::parse($request->to_date)->endOfDay()
            : now()->endOfDay();

        if ($fromDate->greaterThan($toDate)) {
            [$fromDate, $toDate] = [$toDate->copy()->startOfDay(), $fromDate->copy()->endOfDay()];
        }

        $periodDays = min($fromDate->diffInDays($toDate), 30);
        $revenueByDate = Order::select(
                DB::raw('DATE(created_at) as order_date'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->where('payment_status', 'DaThanhToan')
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->groupBy('order_date')
            ->pluck('revenue', 'order_date');

        $revenueChart = collect(range(0, $periodDays))->map(function ($dayOffset) use ($fromDate, $revenueByDate) {
            $date = $fromDate->copy()->addDays($dayOffset);
            $dateKey = $date->format('Y-m-d');

            return [
                'label' => $date->format('d/m'),
                'value' => (float) ($revenueByDate[$dateKey] ?? 0),
            ];
        });

        $stats = [
            'revenue' => Order::where('payment_status', 'DaThanhToan')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->sum('total_amount'),
            'orders' => Order::whereBetween('created_at', [$fromDate, $toDate])->count(),
            'customers' => User::where('role', 'KhachHang')->count(),
            'products' => Product::where('is_active', true)->count(),
        ];

        $orderStatusStats = Order::select('delivery_status', DB::raw('COUNT(*) as total'))
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->groupBy('delivery_status')
            ->pluck('total', 'delivery_status');

        $accountStats = [
            'admins' => User::where('role', 'Admin')->count(),
            'customers' => User::where('role', 'KhachHang')->count(),
            'active' => User::where('is_active', true)->count(),
            'locked' => User::where('is_active', false)->count(),
        ];

        $latestOrders = Order::with('user')
            ->latest()
            ->take(6)
            ->get();

        $topCategories = Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'orderStatusStats',
            'accountStats',
            'latestOrders',
            'topCategories',
            'revenueChart',
            'fromDate',
            'toDate',
        ));
    }

    public function accounts(Request $request)
    {
        $this->ensureAdmin();

        $accounts = User::query()
            ->withCount('orders')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('phone_number', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->status === 'active'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $summary = [
            'total' => User::count(),
            'admins' => User::where('role', 'Admin')->count(),
            'customers' => User::where('role', 'KhachHang')->count(),
            'locked' => User::where('is_active', false)->count(),
        ];

        return view('admin.accounts.index', compact('accounts', 'summary'));
    }

    public function showAccount(User $user)
    {
        $this->ensureAdmin();

        $user->loadCount('orders');
        $latestOrders = $user->orders()
            ->latest()
            ->take(8)
            ->get();

        return view('admin.accounts.show', compact('user', 'latestOrders'));
    }

    public function editAccount(User $user)
    {
        $this->ensureAdmin();

        return view('admin.accounts.edit', compact('user'));
    }

    public function updateAccount(Request $request, User $user)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'gender' => ['nullable', 'string', 'max:10'],
            'age' => ['nullable', 'integer', 'min:1', 'max:120'],
            'birth_date' => ['nullable', 'date'],
            'role' => ['required', Rule::in(['Admin', 'KhachHang'])],
            'is_active' => ['required', 'boolean'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'Cập nhật tài khoản thành công.');
    }

    public function toggleAccountStatus(User $user)
    {
        $this->ensureAdmin();

        if (auth()->id() === $user->id) {
            return back()->with('error', 'Bạn không thể tự khóa tài khoản đang đăng nhập.');
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        return back()->with('success', $user->is_active ? 'Đã mở khóa tài khoản.' : 'Đã khóa tài khoản.');
    }
}
