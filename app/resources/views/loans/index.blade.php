@extends('layouts.app')
@section('title','Loans')
@section('page-title','Store Loans')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <span style="color:var(--muted);font-size:13px">{{ $loans->total() }} loans</span>
    <a href="#" style="background:var(--accent-dk);color:#fff;padding:8px 16px;border-radius:7px;text-decoration:none;font-size:13px;font-weight:600">+ New Loan</a>
</div>
<div class="card" style="padding:0;overflow:hidden">
<table style="width:100%;border-collapse:collapse;font-size:13px">
    <thead><tr style="border-bottom:1px solid var(--border)">
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Loan #</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Customer</th>
        <th style="padding:11px 16px;text-align:right;color:var(--muted);font-size:11px;text-transform:uppercase">Principal</th>
        <th style="padding:11px 16px;text-align:right;color:var(--muted);font-size:11px;text-transform:uppercase">Balance</th>
        <th style="padding:11px 16px;text-align:right;color:var(--muted);font-size:11px;text-transform:uppercase">Installment</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Schedule</th>
        <th style="padding:11px 16px;text-align:center;color:var(--muted);font-size:11px;text-transform:uppercase">Status</th>
    </tr></thead>
    <tbody>
    @forelse($loans as $l)
    @php $pct = $l->total_amount>0?round((1-$l->balance/$l->total_amount)*100):0; @endphp
    <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
        <td style="padding:11px 16px;font-family:monospace;color:var(--accent)">{{ $l->loan_number }}</td>
        <td style="padding:11px 16px;font-weight:500">{{ $l->customer_name }}</td>
        <td style="padding:11px 16px;text-align:right">₱{{ number_format($l->principal_amount,2) }}</td>
        <td style="padding:11px 16px;text-align:right;color:{{ $l->balance>0?'#fbbf24':'#4ade80' }}">₱{{ number_format($l->balance,2) }}</td>
        <td style="padding:11px 16px;text-align:right">₱{{ number_format($l->installment_amount,2) }}</td>
        <td style="padding:11px 16px;color:var(--muted);text-transform:capitalize">{{ str_replace('-',' ',$l->payment_schedule) }}</td>
        <td style="padding:11px 16px;text-align:center">
            <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600;
                {{ $l->status==='active'?'background:#0c2a4a;color:#38bdf8':($l->status==='fully_paid'?'background:#14532d;color:#4ade80':'background:#450a0a;color:#fca5a5') }}">
                {{ ucfirst(str_replace('_',' ',$l->status)) }}
            </span>
        </td>
    </tr>
    @empty
    <tr><td colspan="7" style="padding:40px;text-align:center;color:var(--muted)">No loans yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div style="margin-top:16px">{{ $loans->links() }}</div>
@endsection
