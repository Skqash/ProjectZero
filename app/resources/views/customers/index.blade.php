@extends('layouts.app')
@section('title','Customers')
@section('page-title','Customers')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <span style="color:var(--muted);font-size:13px">{{ $customers->total() }} customers</span>
    <a href="#" style="background:var(--accent-dk);color:#fff;padding:8px 16px;border-radius:7px;text-decoration:none;font-size:13px;font-weight:600">+ Add Customer</a>
</div>
<div class="card" style="padding:0;overflow:hidden">
<table style="width:100%;border-collapse:collapse;font-size:13px">
    <thead><tr style="border-bottom:1px solid var(--border)">
        <th style="padding:11px 16px;text-align:left;color:var(--muted);font-size:11px;text-transform:uppercase">No.</th>
        <th style="padding:11px 16px;text-align:left;color:var(--muted);font-size:11px;text-transform:uppercase">Name</th>
        <th style="padding:11px 16px;text-align:left;color:var(--muted);font-size:11px;text-transform:uppercase">Phone</th>
        <th style="padding:11px 16px;text-align:right;color:var(--muted);font-size:11px;text-transform:uppercase">Store Credit</th>
        <th style="padding:11px 16px;text-align:center;color:var(--muted);font-size:11px;text-transform:uppercase">Status</th>
    </tr></thead>
    <tbody>
    @forelse($customers as $c)
    <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
        <td style="padding:11px 16px;font-family:monospace;color:var(--muted)">{{ $c->customer_number }}</td>
        <td style="padding:11px 16px;font-weight:500">{{ $c->first_name }} {{ $c->last_name }}</td>
        <td style="padding:11px 16px;color:var(--muted)">{{ $c->phone ?? '—' }}</td>
        <td style="padding:11px 16px;text-align:right;color:{{ $c->store_credit>0?'#4ade80':'var(--muted)' }}">₱{{ number_format($c->store_credit,2) }}</td>
        <td style="padding:11px 16px;text-align:center">
            <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600;{{ $c->is_active?'background:#14532d;color:#4ade80':'background:#450a0a;color:#fca5a5' }}">
                {{ $c->is_active?'Active':'Inactive' }}
            </span>
        </td>
    </tr>
    @empty
    <tr><td colspan="5" style="padding:40px;text-align:center;color:var(--muted)">No customers yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div style="margin-top:16px">{{ $customers->links() }}</div>
@endsection
