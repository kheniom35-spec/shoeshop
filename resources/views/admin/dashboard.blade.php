@extends('layouts.admin')
@section('title', 'Dashboard')

@section('styles')
<style>
    .admin-dashboard { color: #f3f4f8; }
    .admin-dashboard .min-w-0 { min-width: 0; }
    .admin-dashboard-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.4rem;
    }
    .admin-dashboard-heading h1 { margin: .25rem 0 .2rem; font-size: clamp(1.5rem, 2.4vw, 2rem); font-weight: 750; letter-spacing: -.035em; }
    .admin-dashboard-heading p { margin: 0; color: #a0a3b2; font-size: .79rem; }
    .admin-page-eyebrow { color: #f46d88; font-size: .66rem; font-weight: 750; letter-spacing: .13em; text-transform: uppercase; }
    .admin-date-chip { padding: .5rem .75rem; border: 1px solid #3a3d4d; border-radius: 9px; color: #d3d5de; font-size: .7rem; white-space: nowrap; }
    .admin-dashboard-grid { display: grid; grid-template-columns: minmax(0, 1fr) 278px; gap: 15px; align-items: stretch; }
    .admin-main-column { display: grid; min-width: 0; align-content: start; gap: 15px; }
    .admin-metric-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 11px; }
    .admin-metric {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 10px;
        padding: 14px 12px;
        border: 1px solid rgba(255,255,255,.025);
        border-radius: 13px;
        background: #2b2e3e;
    }
    .admin-metric-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: 50%;
        color: #fff;
        background: #f04469;
        font-size: .82rem;
    }
    .admin-metric-number { overflow: hidden; color: #f7f7fa; font-size: clamp(1rem, 1.7vw, 1.35rem); font-weight: 750; line-height: 1.1; text-overflow: ellipsis; }
    .admin-metric-label { margin-top: 4px; color: #a5a8b7; font-size: .62rem; white-space: nowrap; }
    .admin-panel { min-width: 0; padding: 16px; border: 1px solid rgba(255,255,255,.025); border-radius: 14px; background: #2b2e3e; }
    .admin-panel-heading { display: flex; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: 12px; }
    .admin-panel-title { margin: 0; color: #f4f4f7; font-size: .82rem; font-weight: 700; }
    .admin-panel-subtitle { margin-top: 3px; color: #9296a6; font-size: .65rem; }
    .admin-panel-link { color: #ff6e89; font-size: .67rem; font-weight: 650; text-decoration: none; white-space: nowrap; }
    .admin-panel-link:hover { color: #ff9aab; }
    .admin-chart-tabs { display: flex; gap: 4px; padding: 3px; border-radius: 8px; background: #242635; }
    .admin-chart-tab { padding: 5px 9px; border: 0; border-radius: 6px; color: #9599a9; background: transparent; font-size: .64rem; }
    .admin-chart-tab.active { color: #f4f4f7; background: #393c4d; }
    .admin-chart-wrap { overflow: hidden; }
    .admin-sales-chart { display: block; width: 100%; height: auto; overflow: visible; }
    .admin-sales-chart .grid-line { stroke: #414455; stroke-width: 1; }
    .admin-sales-chart .chart-sales-area { fill: url(#salesFill); }
    .admin-sales-chart .chart-orders-area { fill: url(#ordersFill); }
    .admin-sales-chart .chart-sales-line { stroke: #f04469; }
    .admin-sales-chart .chart-orders-line { stroke: #49c1bc; }
    .admin-sales-chart .chart-line { fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
    .admin-sales-chart .axis-label { fill: #818597; font-size: 10px; font-family: Inter, sans-serif; }
    .admin-chart-legend { display: flex; align-items: center; gap: 14px; color: #9296a6; font-size: .64rem; }
    .admin-chart-legend span { display: inline-flex; align-items: center; gap: 6px; }
    .admin-legend-dot { width: 7px; height: 7px; border-radius: 50%; background: #f04469; }
    .admin-legend-dot.orders { background: #49c1bc; }
    .admin-chart-footer { display: flex; align-items: center; justify-content: space-between; gap: .8rem; margin-top: 3px; }
    .admin-chart-months { display: grid; grid-template-columns: repeat(12, 1fr); gap: 2px; color: #85899b; font-size: .57rem; text-align: center; }
    .admin-summary-grid { display: grid; grid-template-columns: 1.05fr 1.05fr .95fr; gap: 11px; }
    .admin-summary-card { min-width: 0; min-height: 141px; padding: 14px; border: 1px solid rgba(255,255,255,.025); border-radius: 13px; background: #2b2e3e; }
    .admin-summary-label { color: #c1c3cc; font-size: .68rem; font-weight: 650; }
    .admin-revenue-total { margin: 10px 0 0; color: #fff; font-size: 1.35rem; font-weight: 800; }
    .admin-revenue-caption { color: #9296a6; font-size: .62rem; }
    .admin-mini-chart { width: 100%; height: 45px; margin-top: 8px; overflow: visible; }
    .admin-mini-chart polyline { fill: none; stroke: #f04469; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .admin-customer-chart { display: flex; align-items: center; gap: 12px; margin-top: 13px; }
    .admin-customer-donut {
        display: grid;
        width: 60px;
        height: 60px;
        flex: 0 0 60px;
        place-items: center;
        border-radius: 50%;
        background: conic-gradient(#f04469 0 var(--new-share), #414455 var(--new-share) 100%);
    }
    .admin-customer-donut::after { width: 39px; height: 39px; border-radius: 50%; background: #2b2e3e; content: ""; }
    .admin-customer-legend { display: grid; gap: 5px; color: #a9acb9; font-size: .59rem; }
    .admin-customer-legend span { display: flex; align-items: center; gap: 6px; }
    .admin-customer-legend i { width: 6px; height: 6px; border-radius: 50%; background: #f04469; }
    .admin-customer-legend span:last-child i { background: #626679; }
    .admin-top-product { display: flex; align-items: center; gap: 8px; margin-top: 10px; }
    .admin-top-product + .admin-top-product { margin-top: 8px; }
    .admin-top-product img { width: 35px; height: 35px; flex: 0 0 35px; border-radius: 8px; object-fit: cover; background: #414455; }
    .admin-top-product-name { overflow: hidden; color: #e5e6eb; font-size: .59rem; font-weight: 650; text-overflow: ellipsis; white-space: nowrap; }
    .admin-top-product-meta { color: #9296a6; font-size: .55rem; }
    .admin-top-product-count { margin-left: auto; color: #f6f6f8; font-size: .62rem; font-weight: 700; white-space: nowrap; }
    .admin-recent-panel { display: flex; min-width: 0; flex-direction: column; }
    .admin-recent-list { display: grid; gap: 8px; }
    .admin-recent-order {
        display: grid;
        grid-template-columns: 40px minmax(0, 1fr) auto;
        align-items: center;
        gap: 8px;
        padding: 8px;
        border-radius: 10px;
        background: #242635;
        color: inherit;
        text-decoration: none;
        transition: background .16s ease, transform .16s ease;
    }
    .admin-recent-order:hover { color: inherit; background: #333648; transform: translateY(-1px); }
    .admin-recent-order img { width: 40px; height: 40px; border-radius: 8px; object-fit: cover; background: #3a3d4d; }
    .admin-recent-name { overflow: hidden; color: #f1f1f5; font-size: .64rem; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .admin-recent-meta { margin-top: 3px; color: #9094a4; font-size: .56rem; line-height: 1.45; }
    .admin-status { padding: 4px 6px; border-radius: 5px; color: #f1c768; background: rgba(209,157,49,.16); font-size: .54rem; font-weight: 700; text-align: center; text-transform: capitalize; white-space: nowrap; }
    .admin-status.status-delivered, .admin-status.status-completed { color: #65d8bd; background: rgba(48,180,146,.16); }
    .admin-status.status-cancelled { color: #ff8796; background: rgba(240,68,105,.16); }
    .admin-status.status-shipped, .admin-status.status-dispatched { color: #81b9ff; background: rgba(76,144,220,.16); }
    .admin-recent-empty, .admin-top-empty { padding: 1.5rem .5rem; color: #a0a3b2; font-size: .7rem; text-align: center; }
    .admin-recent-empty i, .admin-top-empty i { display: block; margin-bottom: 8px; color: #777c8f; font-size: 1.3rem; }
    @media (max-width: 1250px) {
        .admin-app { grid-template-columns: 196px minmax(0, 1fr); }
        .admin-dashboard-grid { grid-template-columns: minmax(0, 1fr) 250px; gap: 11px; }
        .admin-metric { gap: 7px; padding: 12px 9px; }
        .admin-metric-icon { width: 33px; height: 33px; flex-basis: 33px; }
        .admin-summary-grid { gap: 8px; }
        .admin-summary-card { padding: 11px; }
    }
    @media (max-width: 1050px) {
        .admin-dashboard-grid { grid-template-columns: minmax(0, 1fr); }
        .admin-recent-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .admin-recent-panel { grid-row: 2; }
    }
    @media (max-width: 700px) {
        .admin-dashboard-heading { align-items: flex-start; }
        .admin-metric-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .admin-summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .admin-summary-card:last-child { grid-column: span 2; }
        .admin-top-product { display: inline-flex; width: calc(50% - 5px); vertical-align: top; }
    }
    @media (max-width: 480px) {
        .admin-dashboard-heading { flex-direction: column; }
        .admin-recent-list { grid-template-columns: 1fr; }
        .admin-summary-grid { grid-template-columns: 1fr; }
        .admin-summary-card:last-child { grid-column: auto; }
        .admin-top-product { display: flex; width: 100%; }
        .admin-panel { padding: 13px; }
        .admin-chart-months { font-size: .49rem; }
    }
</style>
@endsection

@section('content')
<div class="admin-dashboard">
    @php
        $chartLeft = 24;
        $chartRight = 704;
        $chartTop = 15;
        $chartBottom = 195;
        $chartValues = $monthlyData->values();
        $salesMax = max(1, (float) $chartValues->max('sales'));
        $ordersMax = max(1, (int) $chartValues->max('orders'));
        $salesPoints = [];
        $ordersPoints = [];
        $miniSalesPoints = [];
        foreach ($chartValues as $index => $monthData) {
            $x = $chartLeft + ($index * (($chartRight - $chartLeft) / max($chartValues->count() - 1, 1)));
            $salesY = $chartBottom - (((float) $monthData['sales'] / $salesMax) * ($chartBottom - $chartTop));
            $ordersY = $chartBottom - (((int) $monthData['orders'] / $ordersMax) * ($chartBottom - $chartTop));
            $salesPoints[] = number_format($x, 1, '.', '') . ',' . number_format($salesY, 1, '.', '');
            $ordersPoints[] = number_format($x, 1, '.', '') . ',' . number_format($ordersY, 1, '.', '');
            $miniX = $index * (180 / max($chartValues->count() - 1, 1));
            $miniY = 42 - (((float) $monthData['sales'] / $salesMax) * 35);
            $miniSalesPoints[] = number_format($miniX, 1, '.', '') . ',' . number_format($miniY, 1, '.', '');
        }
        $salesPointString = implode(' ', $salesPoints);
        $ordersPointString = implode(' ', $ordersPoints);
        $miniSalesPointString = implode(' ', $miniSalesPoints);
        $newCustomerShare = $customerCount > 0 ? ($newCustomerCount / $customerCount) * 100 : 0;
    @endphp

    <div class="admin-dashboard-heading">
        <div>
            <div class="admin-page-eyebrow">Store overview</div>
            <h1>Hello, {{ Auth::user()->name }}</h1>
            <p>Here are your store's latest order details and performance.</p>
        </div>
        <div class="admin-date-chip"><i class="far fa-calendar me-2"></i>{{ now()->format('D, d M Y') }}</div>
    </div>

    <div class="admin-dashboard-grid">
        <div class="admin-main-column">
            <section class="admin-metric-grid" aria-label="Order summary">
                <article class="admin-metric">
                    <span class="admin-metric-icon"><i class="fas fa-bag-shopping"></i></span>
                    <div class="min-w-0"><div class="admin-metric-number">{{ number_format($orders) }}</div><div class="admin-metric-label">Total Orders</div></div>
                </article>
                <article class="admin-metric">
                    <span class="admin-metric-icon"><i class="fas fa-clock"></i></span>
                    <div class="min-w-0"><div class="admin-metric-number">{{ number_format($pendingOrders) }}</div><div class="admin-metric-label">Pending</div></div>
                </article>
                <article class="admin-metric">
                    <span class="admin-metric-icon"><i class="fas fa-truck-fast"></i></span>
                    <div class="min-w-0"><div class="admin-metric-number">{{ number_format($dispatchedOrders) }}</div><div class="admin-metric-label">Dispatched</div></div>
                </article>
                <article class="admin-metric">
                    <span class="admin-metric-icon"><i class="fas fa-circle-check"></i></span>
                    <div class="min-w-0"><div class="admin-metric-number">{{ number_format($deliveredOrders) }}</div><div class="admin-metric-label">Delivered</div></div>
                </article>
            </section>

            <section class="admin-panel" id="sales-overview" aria-labelledby="admin-sales-title">
                <div class="admin-panel-heading">
                    <div>
                        <h2 class="admin-panel-title" id="admin-sales-title">Performance overview</h2>
                        <div class="admin-panel-subtitle">Sales and orders over the last 12 months</div>
                    </div>
                    <div class="admin-chart-tabs" role="group" aria-label="Chart metric">
                        <button type="button" class="admin-chart-tab active" data-chart-mode="sales" aria-pressed="true">Sales</button>
                        <button type="button" class="admin-chart-tab" data-chart-mode="orders" aria-pressed="false">Orders</button>
                    </div>
                </div>
                <div class="admin-chart-wrap">
                    <svg class="admin-sales-chart" viewBox="0 0 720 220" role="img" aria-label="Monthly sales and order trend chart">
                        <defs>
                            <linearGradient id="salesFill" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="#f04469" stop-opacity=".24"/>
                                <stop offset="100%" stop-color="#f04469" stop-opacity="0"/>
                            </linearGradient>
                            <linearGradient id="ordersFill" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="#49c1bc" stop-opacity=".2"/>
                                <stop offset="100%" stop-color="#49c1bc" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        @foreach([15, 60, 105, 150, 195] as $gridY)
                            <line class="grid-line" x1="24" y1="{{ $gridY }}" x2="704" y2="{{ $gridY }}"/>
                        @endforeach
                        <g data-chart-series="sales">
                            <polygon class="chart-sales-area" points="{{ $chartLeft }},{{ $chartBottom }} {{ $salesPointString }} {{ $chartRight }},{{ $chartBottom }}"/>
                            <polyline class="chart-line chart-sales-line" points="{{ $salesPointString }}"/>
                        </g>
                        <g data-chart-series="orders" hidden>
                            <polygon class="chart-orders-area" points="{{ $chartLeft }},{{ $chartBottom }} {{ $ordersPointString }} {{ $chartRight }},{{ $chartBottom }}"/>
                            <polyline class="chart-line chart-orders-line" points="{{ $ordersPointString }}"/>
                        </g>
                    </svg>
                </div>
                <div class="admin-chart-footer">
                    <div class="admin-chart-months">
                        @foreach($chartValues as $monthData)
                            <span>{{ $monthData['label'] }}</span>
                        @endforeach
                    </div>
                    <div class="admin-chart-legend">
                        <span><i class="admin-legend-dot" data-legend="sales"></i>Sales</span>
                        <span><i class="admin-legend-dot orders" data-legend="orders"></i>Orders</span>
                    </div>
                </div>
            </section>

            <section class="admin-summary-grid" aria-label="Store insights">
                <article class="admin-summary-card">
                    <div class="admin-summary-label">Total Revenue</div>
                    <div class="admin-revenue-total">&#8377;{{ number_format($revenue, 2) }}</div>
                    <div class="admin-revenue-caption">Excludes cancelled orders</div>
                    <svg class="admin-mini-chart" viewBox="0 0 180 45" preserveAspectRatio="none" aria-label="Monthly revenue sparkline">
                        <polyline points="{{ $miniSalesPointString }}"/>
                    </svg>
                </article>

                <article class="admin-summary-card">
                    <div class="admin-summary-label">Customers</div>
                    <div class="admin-customer-chart">
                        <div class="admin-customer-donut" style="--new-share: {{ number_format($newCustomerShare, 2, '.', '') }}%"></div>
                        <div class="admin-customer-legend">
                            <span><i></i>New this month: {{ number_format($newCustomerCount) }}</span>
                            <span><i></i>Earlier: {{ number_format(max(0, $customerCount - $newCustomerCount)) }}</span>
                        </div>
                    </div>
                    <div class="admin-revenue-caption mt-2">{{ number_format($customerCount) }} customer accounts</div>
                </article>

                <article class="admin-summary-card">
                    <div class="admin-summary-label">Top Selling</div>
                    @forelse($topProducts as $item)
                        @if($item->product)
                            <div class="admin-top-product">
                                <img src="{{ $item->product->image ?: asset('images/login-shoe.jpg') }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/login-shoe.jpg') }}'">
                                <div class="min-w-0">
                                    <div class="admin-top-product-name">{{ $item->product->name }}</div>
                                    <div class="admin-top-product-meta">{{ $item->quantity_sold }} sold</div>
                                </div>
                                <span class="admin-top-product-count">&#8377;{{ number_format($item->product->price, 0) }}</span>
                            </div>
                        @endif
                    @empty
                        <div class="admin-top-empty"><i class="fas fa-chart-simple"></i>No sales yet</div>
                    @endforelse
                </article>
            </section>
        </div>

        <aside class="admin-panel admin-recent-panel" aria-labelledby="recent-orders-title">
            <div class="admin-panel-heading">
                <div>
                    <h2 class="admin-panel-title" id="recent-orders-title">Recent Orders</h2>
                    <div class="admin-panel-subtitle">Latest customer purchases</div>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="admin-panel-link" aria-label="View all orders"><i class="fas fa-arrow-up-right-from-square"></i></a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="admin-recent-empty"><i class="fas fa-receipt"></i>No orders to show yet.</div>
            @else
                <div class="admin-recent-list">
                    @foreach($recentOrders as $order)
                        @php
                            $firstItem = $order->items->first();
                            $orderProduct = $firstItem?->product;
                            $orderStatus = strtolower($order->status);
                        @endphp
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="admin-recent-order">
                            <img src="{{ $orderProduct?->image ?: asset('images/login-shoe.jpg') }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/login-shoe.jpg') }}'">
                            <span class="min-w-0">
                                <span class="admin-recent-name d-block">{{ $orderProduct?->name ?: 'Order #' . $order->id }}</span>
                                <span class="admin-recent-meta d-block">{{ $order->items->sum('quantity') }} item(s)<br>{{ $order->created_at->format('d M Y · g:i A') }}</span>
                            </span>
                            <span class="admin-status status-{{ $orderStatus }}">{{ ucfirst($order->status) }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('[data-chart-mode]').forEach((button) => {
        button.addEventListener('click', () => {
            const mode = button.dataset.chartMode;
            document.querySelectorAll('[data-chart-mode]').forEach((tab) => {
                const isActive = tab === button;
                tab.classList.toggle('active', isActive);
                tab.setAttribute('aria-pressed', String(isActive));
            });
            document.querySelectorAll('[data-chart-series]').forEach((series) => {
                series.hidden = series.dataset.chartSeries !== mode;
            });
        });
    });
</script>
@endsection
