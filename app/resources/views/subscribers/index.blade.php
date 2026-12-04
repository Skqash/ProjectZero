@extends('layouts.app')
@section('title','Internet Subscribers')
@section('page-title','Internet Subscribers')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <span style="color:var(--muted);font-size:13px">{{ $subscribers->total() }} subscribers</span>
    <a href="#" style="background:var(--accent-dk);color:#fff;padding:8px 16px;border-radius:7px;text-decoration:none;font-size:13px;font-weight:600">+ Add Subscriber</a>
</div>
<div class="card" style="padding:0;overflow:hidden">
<table style="width:100%;border-collapse:collapse;font-size:13px">
    <thead><tr style="border-bottom:1px solid var(--border)">
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Subscriber #</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Account Name</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Customer</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Plan</th>
        <th style="padding:11px 16px;text-align:right;color:var(--muted);font-size:11px;text-transform:uppercase">Monthly Fee</th>
        <th style="padding:11px 16px;text-align:center;color:var(--muted);font-size:11px;text-transform:uppercase">Bill Day</th>
        <th style="padding:11px 16px;text-align:center;color:var(--muted);font-size:11px;text-transform:uppercase">Status</th>
    </tr></thead>
    <tbody>
    @forelse($subscribers as $s)
    <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
        <td style="padding:11px 16px;font-family:monospace;color:var(--accent)">{{ $s->subscriber_number }}</td>
        <td style="padding:11px 16px;font-weight:500">{{ $s->account_name }}</td>
        <td style="padding:11px 16px;color:var(--muted)">{{ $s->customer_name }}</td>
        <td style="padding:11px 16px">{{ $s->plan_name }}</td>
        <td style="padding:11px 16px;text-align:right">₱{{ number_format($s->monthly_fee,2) }}</td>
        <td style="padding:11px 16px;text-align:center;color:var(--muted)">Day {{ $s->billing_day }}</td>
        <td style="padding:11px 16px;text-align:center">
            <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600;
                {{ $s->status==='active'?'background:#14532d;color:#4ade80':($s->status==='suspended'?'background:#451a03;color:#fbbf24':'background:#450a0a;color:#fca5a5') }}">
                {{ ucfirst($s->status) }}
            </span>
        </td>
    </tr>
    @empty
    <tr><td colspan="7" style="padding:40px;text-align:center;color:var(--muted)">No subscribers yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div style="margin-top:16px">{{ $subscribers->links() }}</div>
@endsection
