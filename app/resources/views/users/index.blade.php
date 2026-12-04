@extends('layouts.app')
@section('title','Users')
@section('page-title','User Management')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <span style="color:var(--muted);font-size:13px">{{ $users->total() }} users</span>
    <a href="#" style="background:var(--accent-dk);color:#fff;padding:8px 16px;border-radius:7px;text-decoration:none;font-size:13px;font-weight:600">+ Add User</a>
</div>
<div class="card" style="padding:0;overflow:hidden">
<table style="width:100%;border-collapse:collapse;font-size:13px">
    <thead><tr style="border-bottom:1px solid var(--border)">
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Name</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Username</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Role</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Station</th>
        <th style="padding:11px 16px;color:var(--muted);font-size:11px;text-transform:uppercase">Last Login</th>
        <th style="padding:11px 16px;text-align:center;color:var(--muted);font-size:11px;text-transform:uppercase">Status</th>
    </tr></thead>
    <tbody>
    @forelse($users as $u)
    <tr style="border-bottom:1px solid rgba(255,255,255,.04)">
        <td style="padding:11px 16px;font-weight:500">{{ $u->name }}</td>
        <td style="padding:11px 16px;font-family:monospace;color:var(--muted)">{{ $u->username }}</td>
        <td style="padding:11px 16px">
            <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600;text-transform:capitalize;
                {{ $u->role_name==='admin'?'background:#2d1b69;color:#a78bfa':($u->role_name==='manager'?'background:#0c2a4a;color:#38bdf8':'background:#1e293b;color:#94a3b8') }}">
                {{ $u->role_name }}
            </span>
        </td>
        <td style="padding:11px 16px;color:var(--muted)">{{ $u->station_name ?? '—' }}</td>
        <td style="padding:11px 16px;color:var(--muted);font-size:12px">{{ $u->last_login_at ? \Carbon\Carbon::parse($u->last_login_at)->diffForHumans() : 'Never' }}</td>
        <td style="padding:11px 16px;text-align:center">
            <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600;{{ $u->is_active?'background:#14532d;color:#4ade80':'background:#450a0a;color:#fca5a5' }}">
                {{ $u->is_active?'Active':'Inactive' }}
            </span>
        </td>
    </tr>
    @empty
    <tr><td colspan="6" style="padding:40px;text-align:center;color:var(--muted)">No users found.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div style="margin-top:16px">{{ $users->links() }}</div>
@endsection
