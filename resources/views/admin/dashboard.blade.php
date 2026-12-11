@extends('layouts.admin')

@section('title', 'Thống kê - Quản trị KINETIC ROOTS')
@section('kicker', 'Tổng quan hệ thống')
@section('page_title', 'Thống kê')

@section('content')
<section class="panel filter-panel-admin">
    <div>
        <span class="panel-kicker">Khoảng thời gian</span>
        <h2>Lọc dữ liệu thống kê</h2>
    </div>

    <form action="{{ route('admin.dashboard') }}" method="GET" class="date-filter">
        <label>
            Từ ngày
            <input type="date" name="from_date" value="{{ request('from_date', $fromDate->format('Y-m-d')) }}">
        </label>
        <label>
            Đến ngày
            <input type="date" name="to_date" value="{{ request('to_date', $toDate->format('Y-m-d')) }}">
        </label>
        <button type="submit"><i class="ti ti-filter"></i> Xem thống kê</button>
        <a href="{{ route('admin.dashboard') }}">7 ngày gần nhất</a>
    </form>
</section>

<section class="stat-grid">
    <article class="stat-card accent">
        <div>
            <span>Doanh thu đã thanh toán</span>
            <strong>{{ number_format($stats['revenue'], 0, ',', '.') }}đ</strong>
        </div>
        <i class="ti ti-cash"></i>
    </article>
    <article class="stat-card">
        <div>
            <span>Tổng đơn hàng</span>
            <strong>{{ $stats['orders'] }}</strong>
        </div>
        <i class="ti ti-package"></i>
    </article>
    <article class="stat-card">
        <div>
            <span>Khách hàng</span>
            <strong>{{ $stats['customers'] }}</strong>
        </div>
        <i class="ti ti-users"></i>
    </article>
    <article class="stat-card">
        <div>
            <span>Sản phẩm đang bán</span>
            <strong>{{ $stats['products'] }}</strong>
        </div>
        <i class="ti ti-shirt"></i>
    </article>
</section>

<section class="panel chart-panel">
    <div class="panel-head">
        <div>
            <span class="panel-kicker">Doanh thu</span>
            <h2>Biểu đồ doanh thu từ {{ $fromDate->format('d/m/Y') }} đến {{ $toDate->format('d/m/Y') }}</h2>
        </div>
    </div>

    @php
        $chartWidth = 760;
        $chartHeight = 240;
        $paddingX = 44;
        $paddingTop = 24;
        $paddingBottom = 42;
        $maxRevenue = max(1, (float) $revenueChart->max('value'));
        $pointCount = max(1, $revenueChart->count() - 1);
        $points = $revenueChart->values()->map(function ($item, $index) use ($chartWidth, $chartHeight, $paddingX, $paddingTop, $paddingBottom, $maxRevenue, $pointCount) {
            $plotWidth = $chartWidth - ($paddingX * 2);
            $plotHeight = $chartHeight - $paddingTop - $paddingBottom;
            $x = $paddingX + (($plotWidth / $pointCount) * $index);
            $y = $paddingTop + ($plotHeight - (($item['value'] / $maxRevenue) * $plotHeight));

            return [
                'x' => round($x, 2),
                'y' => round($y, 2),
                'label' => $item['label'],
                'value' => $item['value'],
            ];
        });
        $polyline = $points->map(fn ($point) => $point['x'] . ',' . $point['y'])->implode(' ');
    @endphp

    <div class="line-chart">
        <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" role="img" aria-label="Biểu đồ doanh thu theo thời gian">
            <line x1="{{ $paddingX }}" y1="{{ $chartHeight - $paddingBottom }}" x2="{{ $chartWidth - $paddingX }}" y2="{{ $chartHeight - $paddingBottom }}" class="axis" />
            <line x1="{{ $paddingX }}" y1="{{ $paddingTop }}" x2="{{ $paddingX }}" y2="{{ $chartHeight - $paddingBottom }}" class="axis" />

            @foreach([0.25, 0.5, 0.75] as $grid)
                @php $gridY = $paddingTop + (($chartHeight - $paddingTop - $paddingBottom) * $grid); @endphp
                <line x1="{{ $paddingX }}" y1="{{ $gridY }}" x2="{{ $chartWidth - $paddingX }}" y2="{{ $gridY }}" class="grid-line" />
            @endforeach

            <polyline points="{{ $polyline }}" class="revenue-line" />

            @foreach($points as $point)
                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5" class="chart-dot" />
                <text x="{{ $point['x'] }}" y="{{ $chartHeight - 14 }}" text-anchor="middle" class="chart-label">{{ $point['label'] }}</text>
                <text x="{{ $point['x'] }}" y="{{ max(14, $point['y'] - 12) }}" text-anchor="middle" class="chart-value">
                    {{ $point['value'] > 0 ? number_format($point['value'] / 1000, 0, ',', '.') . 'K' : '0' }}
                </text>
            @endforeach
        </svg>
    </div>
</section>

<section class="admin-grid two-cols">
    <div class="panel">
        <div class="panel-head">
            <div>
                <span class="panel-kicker">Đơn hàng</span>
                <h2>Trạng thái giao hàng</h2>
            </div>
        </div>

        @php
            $statusLabels = [
                'ChoXuLy' => 'Chờ xử lý',
                'DangXuLy' => 'Đang xử lý',
                'DangGiao' => 'Đang giao',
                'DaGiao' => 'Đã giao',
                'DaHuy' => 'Đã hủy',
            ];
            $maxStatus = max(1, (int) $orderStatusStats->max());
        @endphp

        <div class="status-list">
            @foreach($statusLabels as $key => $label)
                @php
                    $total = $orderStatusStats[$key] ?? 0;
                    $width = ($total / $maxStatus) * 100;
                @endphp
                <div class="status-row">
                    <div class="status-meta">
                        <span>{{ $label }}</span>
                        <strong>{{ $total }}</strong>
                    </div>
                    <div class="bar"><span style="width: {{ $width }}%"></span></div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <span class="panel-kicker">Tài khoản</span>
                <h2>Tình trạng người dùng</h2>
            </div>
        </div>

        <div class="mini-stat-list">
            <div><span>Quản trị viên</span><strong>{{ $accountStats['admins'] }}</strong></div>
            <div><span>Khách hàng</span><strong>{{ $accountStats['customers'] }}</strong></div>
            <div><span>Đang hoạt động</span><strong>{{ $accountStats['active'] }}</strong></div>
            <div><span>Bị khóa</span><strong>{{ $accountStats['locked'] }}</strong></div>
        </div>
    </div>
</section>

<section class="admin-grid two-cols">
    <div class="panel">
        <div class="panel-head">
            <div>
                <span class="panel-kicker">Gần đây</span>
                <h2>Đơn hàng mới</h2>
            </div>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestOrders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->user?->name ?? 'Khách lẻ' }}</td>
                            <td>{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                            <td><span class="pill">{{ $statusLabels[$order->delivery_status] ?? $order->delivery_status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty-cell">Chưa có đơn hàng.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <span class="panel-kicker">Danh mục</span>
                <h2>Số lượng sản phẩm</h2>
            </div>
        </div>

        <div class="category-rank">
            @forelse($topCategories as $category)
                <div>
                    <span>{{ $category->name }}</span>
                    <strong>{{ $category->products_count }} sản phẩm</strong>
                </div>
            @empty
                <p class="muted">Chưa có danh mục.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
