@extends('layouts.app')
@section('title','Repair Jobs')
@section('page-title','Repair Job Orders')
@section('content')
@php
$statusColors=['received'=>'background:#0c2a4a;color:#38bdf8','diagnosing'=>'background:#451a03;color:#fbbf24','waiting_parts'=>'background:#451a03;color:#fbbf24','in_repair'=>'background:#0c2a4a;color:#38bdf8','for_pickup'=>'background:#14532d;color:#4ade80','released'=>'background:#1e293b;color:#94a3b8','cancelled'=>'background:#450a0a;color:#fca5a5'];
$statusLabels=['received'=>'Received','diagnosing'=>'Diagnosing','waiting_parts'=>'Waiting Parts','in_repair'=>'In Repair','for_pickup'=>'For Pickup','released'=>'Released','cancelled'=>'Cancelled'];
@endphp
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <span style="color:var(--muted);font-size:13px">{{ $jobs->total() }} job orders</span>
    <a href="#" style="background:var(--accent-dk);color:#fff;padding:8px 16px;border-radius:7px;text-decoration:none;font-size:13px;font-weight:600">+ New Job Order</a>
</div>
<div class="card" style="padding:0;overflow:hidden">
<table style="width:100%;border-collapse:collapse;font-size:13px">
    <thead><tr style="border-bottom:1px solid var(--border)">
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Job #</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Type</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Customer</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Device</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Technician</th>
        <th style="padding:11px 16px;text-align:right;color:var(--muted);font-size:11px;text-transform:uppercase">Amount</th>
        <th style="padding:11px 16px;text-align:center;color:var(--muted);font-size:11px;text-transform:uppercase">Status</th>
    </tr></thead>
    <tbody>
    @forelse($jobs as $j)
    <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
        <td style="padding:11px 16px;font-family:monospace;color:var(--accent)">{{ $j->job_number }}</td>
        <td style="padding:11px 16px;color:var(--muted)">{{ $j->category_name }}</td>
        <td style="padding:11px 16px;font-weight:500">{{ $j->cust_name }}</td>
        <td style="padding:11px 16px;color:var(--muted)">{{ $j->device_type }}{{ $j->device_brand?' · '.$j->device_brand:'' }}</td>
        <td style="padding:11px 16px;color:var(--muted)">{{ $j->technician ?? '—' }}</td>
        <td style="padding:11px 16px;text-align:right">{{ $j->final_cost?'₱'.number_format($j->final_cost,2):($j->estimated_cost?'~₱'.number_format($j->estimated_cost,2):'—') }}</td>
        <td style="padding:11px 16px;text-align:center">
            <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600;{{ $statusColors[$j->status]??'' }}">{{ $statusLabels[$j->status]??$j->status }}</span>
        </td>
    </tr>
    @empty
    <tr><td colspan="7" style="padding:40px;text-align:center;color:var(--muted)">No repair jobs yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div style="margin-top:16px">{{ $jobs->links() }}</div>
@endsection
