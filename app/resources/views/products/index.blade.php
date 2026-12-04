@extends('layouts.app')
@section('title','Products')
@section('page-title','Products')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <span style="color:var(--muted);font-size:13px">{{ $products->total() }} products</span>
    <a href="#" style="background:var(--accent-dk);color:#fff;padding:8px 16px;border-radius:7px;text-decoration:none;font-size:13px;font-weight:600">+ Add Product</a>
</div>
<div class="card" style="padding:0;overflow:hidden">
<table style="width:100%;border-collapse:collapse;font-size:13px">
    <thead><tr style="border-bottom:1px solid var(--border)">
        <th style="padding:11px 16px;text-align:left;color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:.05em">SKU</th>
        <th style="padding:11px 16px;text-align:left;color:var(--muted);font-size:11px;text-transform:uppercase">Product Name</th>
        <th style="padding:11px 16px;text-align:left;color:var(--muted);font-size:11px;text-transform:uppercase">Category</th>
        <th style="padding:11px 16px;text-align:right;color:var(--muted);font-size:11px;text-transform:uppercase">Cost</th>
        <th style="padding:11px 16px;text-align:right;color:var(--muted);font-size:11px;text-transform:uppercase">Price</th>
        <th style="padding:11px 16px;text-align:center;color:var(--muted);font-size:11px;text-transform:uppercase">Status</th>
    </tr></thead>
    <tbody>
    @forelse($products as $p)
    <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
        <td style="padding:11px 16px;font-family:monospace;color:var(--muted)">{{ $p->sku }}</td>
        <td style="padding:11px 16px;font-weight:500">{{ $p->name }}</td>
        <td style="padding:11px 16px;color:var(--muted)">{{ $p->category_name }}</td>
        <td style="padding:11px 16px;text-align:right">₱{{ number_format($p->cost_price,2) }}</td>
        <td style="padding:11px 16px;text-align:right;color:#38bdf8;font-weight:600">₱{{ number_format($p->selling_price,2) }}</td>
        <td style="padding:11px 16px;text-align:center">
            <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600;{{ $p->is_active?'background:#14532d;color:#4ade80':'background:#450a0a;color:#fca5a5' }}">
                {{ $p->is_active?'Active':'Inactive' }}
            </span>
        </td>
    </tr>
    @empty
    <tr><td colspan="6" style="padding:40px;text-align:center;color:var(--muted)">No products yet. Add your first product.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div style="margin-top:16px">{{ $products->links() }}</div>
@endsection
