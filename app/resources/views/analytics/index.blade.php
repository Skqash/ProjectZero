@extends('layouts.app')
@section('title','Analytics')
@section('page-title','Analytics & Reports')

@section('content')
<style>
.kpi-row{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;margin-bottom:22px}
.kpi{background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:18px 20px}
.kpi-label{color:var(--muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px}
.kpi-val{font-size:28px;font-weight:700;line-height:1}
.kpi-sub{font-size:12px;color:var(--muted);margin-top:5px}
.up{color:#22c55e}.down{color:#ef4444}.neutral{color:#94a3b8}
.row2{display:grid;grid-template-columns:2fr 1fr;gap:14px;margin-bottom:16px}
.row3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:16px}
.row2b{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px}
.panel{background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:20px}
.panel-title{font-size:13px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:16px}
.chart-wrap{position:relative;height:220px;width:100%}
.chart-wrap canvas{width:100%!important}
table.data{width:100%;border-collapse:collapse;font-size:13px}
table.data th{color:var(--muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;padding:6px 8px;border-bottom:1px solid var(--border);text-align:left}
table.data td{padding:9px 8px;border-bottom:1px solid rgba(255,255,255,.04);vertical-align:middle}
table.data tr:last-child td{border:none}
.badge{display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600}
.b-green{background:#14532d;color:#4ade80}
.b-yellow{background:#451a03;color:#fbbf24}
.b-red{background:#450a0a;color:#fca5a5}
.b-blue{background:#0c2a4a;color:#38bdf8}
.b-gray{background:#1e293b;color:#94a3b8}
.bar-row{display:flex;align-items:center;gap:10px;margin-bottom:10px;font-size:13px}
.bar-bg{flex:1;background:rgba(255,255,255,.07);border-radius:4px;height:8px;overflow:hidden}
.bar-fill{height:100%;border-radius:4px;background:var(--accent)}
.money{font-variant-numeric:tabular-nums}
</style>

{{-- KPI Row --}}
<div class="kpi-row">
    <div class="kpi">
        <div class="kpi-label">Revenue Today</div>
        <div class="kpi-val money">₱{{ number_format($revenueToday,2) }}</div>
        <div class="kpi-sub">{{ $salesToday }} transaction{{ $salesToday!=1?'s':'' }}</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Revenue This Month</div>
        <div class="kpi-val money">₱{{ number_format($revenueMonth,2) }}</div>
        <div class="kpi-sub {{ $revenueGrowth>=0?'up':'down' }}">
            {{ $revenueGrowth>=0?'▲':'▼' }} {{ abs($revenueGrowth) }}% vs last month
        </div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Sales This Month</div>
        <div class="kpi-val">{{ number_format($salesMonth) }}</div>
        <div class="kpi-sub neutral">{{ $voidsMonth }} void{{ $voidsMonth!=1?'s':'' }} this month</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Active Loans</div>
        <div class="kpi-val">{{ number_format($loanStats['active']) }}</div>
        <div class="kpi-sub money">₱{{ number_format($loanStats['total_balance'],2) }} outstanding</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Subscribers</div>
        <div class="kpi-val">{{ number_format($subscriberStats['active']) }}</div>
        <div class="kpi-sub">{{ $subscriberStats['unpaid_bills'] }} unpaid bill{{ $subscriberStats['unpaid_bills']!=1?'s':'' }}</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Pending Repairs</div>
        @php $pending = collect($repairStats)->filter(fn($r)=>!in_array($r->status,['released','cancelled']))->sum('count') @endphp
        <div class="kpi-val">{{ $pending }}</div>
        <div class="kpi-sub">{{ $repairStats['for_pickup']->count ?? 0 }} ready for pickup</div>
    </div>
</div>

{{-- Revenue Chart + Hourly --}}
<div class="row2">
    <div class="panel">
        <div class="panel-title">Daily Revenue — Last 30 Days</div>
        <div class="chart-wrap"><canvas id="revChart"></canvas></div>
    </div>
    <div class="panel">
        <div class="panel-title">Today by Hour</div>
        <div class="chart-wrap"><canvas id="hourChart"></canvas></div>
    </div>
</div>

{{-- Payment Breakdown + Top Categories --}}
<div class="row2b">
    <div class="panel">
        <div class="panel-title">Payment Methods — This Month</div>
        @if($paymentBreakdown->isEmpty())
            <p style="color:var(--muted);font-size:13px;text-align:center;padding:30px 0">No data yet</p>
        @else
        @php $maxP = $paymentBreakdown->max('total') ?: 1 @endphp
        @foreach($paymentBreakdown as $p)
        <div class="bar-row">
            <span style="width:110px;text-transform:capitalize">{{ str_replace('_',' ',$p->payment_method) }}</span>
            <div class="bar-bg"><div class="bar-fill" style="width:{{ round($p->total/$maxP*100) }}%"></div></div>
            <span class="money" style="width:110px;text-align:right;color:var(--muted)">₱{{ number_format($p->total,2) }}</span>
        </div>
        @endforeach
        @endif
    </div>
    <div class="panel">
        <div class="panel-title">Top Categories — This Month</div>
        @if($topCategories->isEmpty())
            <p style="color:var(--muted);font-size:13px;text-align:center;padding:30px 0">No data yet</p>
        @else
        @php $maxC = $topCategories->max('revenue') ?: 1 @endphp
        @foreach($topCategories as $c)
        <div class="bar-row">
            <span style="width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $c->name }}</span>
            <div class="bar-bg"><div class="bar-fill" style="width:{{ round($c->revenue/$maxC*100) }}%;background:#a78bfa"></div></div>
            <span class="money" style="width:100px;text-align:right;color:var(--muted)">₱{{ number_format($c->revenue,0) }}</span>
        </div>
        @endforeach
        @endif
    </div>
</div>

{{-- Top Products + Low Stock --}}
<div class="row2b">
    <div class="panel">
        <div class="panel-title">Top 10 Products — This Month</div>
        @if($topProducts->isEmpty())
            <p style="color:var(--muted);font-size:13px;text-align:center;padding:30px 0">No sales yet</p>
        @else
        <table class="data">
            <thead><tr><th>#</th><th>Product</th><th style="text-align:right">Qty</th><th style="text-align:right">Revenue</th></tr></thead>
            <tbody>
            @foreach($topProducts as $i=>$p)
            <tr>
                <td style="color:var(--muted)">{{ $i+1 }}</td>
                <td>{{ $p->name }}</td>
                <td style="text-align:right">{{ number_format($p->qty_sold,0) }}</td>
                <td style="text-align:right" class="money">₱{{ number_format($p->revenue,2) }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
    <div class="panel">
        <div class="panel-title">Low Stock Alert</div>
        @if($lowStock->isEmpty())
            <p style="color:#22c55e;font-size:13px;text-align:center;padding:30px 0">✓ All stock levels OK</p>
        @else
        <table class="data">
            <thead><tr><th>Product</th><th>Station</th><th style="text-align:right">Qty</th><th style="text-align:right">Min</th></tr></thead>
            <tbody>
            @foreach($lowStock as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td style="color:var(--muted)">{{ $s->station }}</td>
                <td style="text-align:right"><span class="badge b-red">{{ $s->quantity }}</span></td>
                <td style="text-align:right;color:var(--muted)">{{ $s->reorder_level }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>

{{-- Repair Board + Subscriber/Loan Summary --}}
<div class="row3">
    <div class="panel">
        <div class="panel-title">Repair Job Board</div>
        @php
        $statuses = ['received'=>['label'=>'Received','class'=>'b-blue'],'diagnosing'=>['label'=>'Diagnosing','class'=>'b-yellow'],'waiting_parts'=>['label'=>'Waiting Parts','class'=>'b-yellow'],'in_repair'=>['label'=>'In Repair','class'=>'b-blue'],'for_pickup'=>['label'=>'For Pickup','class'=>'b-green'],'released'=>['label'=>'Released','class'=>'b-gray'],'cancelled'=>['label'=>'Cancelled','class'=>'b-gray']];
        @endphp
        @foreach($statuses as $key=>$s)
        <div style="display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid rgba(255,255,255,.04)">
            <span class="badge {{ $s['class'] }}">{{ $s['label'] }}</span>
            <span style="font-weight:600;font-size:16px">{{ $repairStats[$key]->count ?? 0 }}</span>
        </div>
        @endforeach
    </div>
    <div class="panel">
        <div class="panel-title">Subscriber Summary</div>
        <div style="display:flex;flex-direction:column;gap:14px;margin-top:4px">
            <div><div class="kpi-label">Active</div><div class="kpi-val up">{{ $subscriberStats['active'] }}</div></div>
            <div><div class="kpi-label">Suspended</div><div class="kpi-val down">{{ $subscriberStats['suspended'] }}</div></div>
            <div><div class="kpi-label">Unpaid Bills</div><div class="kpi-val" style="color:#f59e0b">{{ $subscriberStats['unpaid_bills'] }}</div></div>
            <div><div class="kpi-label">Collected This Month</div><div class="kpi-val money" style="font-size:18px">₱{{ number_format($subscriberStats['collected_month'],2) }}</div></div>
        </div>
    </div>
    <div class="panel">
        <div class="panel-title">Loan Summary</div>
        <div style="display:flex;flex-direction:column;gap:14px;margin-top:4px">
            <div><div class="kpi-label">Active Loans</div><div class="kpi-val">{{ $loanStats['active'] }}</div></div>
            <div><div class="kpi-label">Total Outstanding</div><div class="kpi-val money" style="font-size:18px">₱{{ number_format($loanStats['total_balance'],2) }}</div></div>
            <div><div class="kpi-label">Collected This Month</div><div class="kpi-val money" style="font-size:18px">₱{{ number_format($loanStats['collected_month'],2) }}</div></div>
        </div>
    </div>
</div>

{{-- Recent Sales --}}
<div class="panel">
    <div class="panel-title">Recent Completed Sales</div>
    @if($recentSales->isEmpty())
        <p style="color:var(--muted);font-size:13px;text-align:center;padding:20px 0">No sales yet</p>
    @else
    <table class="data">
        <thead><tr><th>Receipt</th><th>Customer</th><th>Cashier</th><th>Amount</th><th>Time</th></tr></thead>
        <tbody>
        @foreach($recentSales as $s)
        <tr>
            <td style="font-family:monospace;color:var(--accent)">{{ $s->receipt_number }}</td>
            <td>{{ $s->customer }}</td>
            <td style="color:var(--muted)">{{ $s->cashier }}</td>
            <td class="money">₱{{ number_format($s->total_amount,2) }}</td>
            <td style="color:var(--muted);font-size:12px">{{ \Carbon\Carbon::parse($s->created_at)->format('M d, h:i A') }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const accent  = '#38bdf8';
const purple  = '#a78bfa';
const muted   = '#475569';
const grid    = 'rgba(255,255,255,0.05)';
const defFont = { family:'system-ui,-apple-system,sans-serif', size:11, color:'#64748b' };

Chart.defaults.color = '#64748b';
Chart.defaults.font  = defFont;

// ── 30-day revenue ───────────────────────────────────────────────────────────
const revData = @json($chartDays);
new Chart(document.getElementById('revChart'), {
    type:'bar',
    data:{
        labels: revData.map(d=>d.date),
        datasets:[{
            label:'Revenue (₱)',
            data: revData.map(d=>d.total),
            backgroundColor: 'rgba(56,189,248,0.25)',
            borderColor: accent,
            borderWidth: 1.5,
            borderRadius: 3,
        }]
    },
    options:{
        responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{display:false}, tooltip:{
            callbacks:{ label: ctx => ' ₱'+ctx.parsed.y.toLocaleString('en-PH',{minimumFractionDigits:2}) }
        }},
        scales:{
            x:{ grid:{color:grid}, ticks:{maxTicksLimit:8} },
            y:{ grid:{color:grid}, ticks:{ callback: v=>'₱'+v.toLocaleString() } }
        }
    }
});

// ── Hourly ───────────────────────────────────────────────────────────────────
const hourData = @json($hourlyChart);
new Chart(document.getElementById('hourChart'), {
    type:'line',
    data:{
        labels: hourData.map(d=>d.hour),
        datasets:[{
            label:'Revenue',
            data: hourData.map(d=>d.total),
            borderColor: purple,
            backgroundColor: 'rgba(167,139,250,0.15)',
            borderWidth:2, fill:true, tension:0.4,
            pointRadius:3, pointBackgroundColor:purple,
        }]
    },
    options:{
        responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{display:false}, tooltip:{
            callbacks:{ label: ctx=>' ₱'+ctx.parsed.y.toLocaleString('en-PH',{minimumFractionDigits:2}) }
        }},
        scales:{
            x:{ grid:{color:grid}, ticks:{maxTicksLimit:8} },
            y:{ grid:{color:grid}, ticks:{ callback: v=>'₱'+v.toLocaleString() } }
        }
    }
});
</script>
@endsection
