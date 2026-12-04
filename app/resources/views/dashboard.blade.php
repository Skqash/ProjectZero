@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-label">Sales Today</div>
        <div class="stat-value">{{ number_format($stats['sales_today']) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Revenue Today</div>
        <div class="stat-value money">{{ number_format($stats['revenue_today'], 2) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Low Stock Items</div>
        <div class="stat-value" style="color: {{ $stats['low_stock'] > 0 ? '#f59e0b' : '#22c55e' }}">
            {{ number_format($stats['low_stock']) }}
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pending Repairs</div>
        <div class="stat-value">{{ number_format($stats['pending_repairs']) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Active Loans</div>
        <div class="stat-value">{{ number_format($stats['active_loans']) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Active Subscribers</div>
        <div class="stat-value">{{ number_format($stats['active_subscribers']) }}</div>
    </div>
</div>

<div class="card">
    <div style="color:var(--muted); font-size:13px; text-align:center; padding: 40px 0;">
        Welcome, <strong style="color:var(--text)">{{ auth()->user()->name }}</strong>.
        More modules coming soon.
    </div>
</div>
@endsection
