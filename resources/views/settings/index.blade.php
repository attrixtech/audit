@extends('layouts.app')

@section('title', 'Firm Settings & Audit Logs')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1" style="color: #1e3a5f;">Firm Settings &amp; System Audit Logs</h1>
    <p class="text-muted small mb-0">Configure CA firm profile, billing defaults, WhatsApp integration readiness, and inspect audit logs.</p>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <form action="{{ route('settings.update') }}" method="POST" class="ca-card p-3 mb-3">
            @csrf
            <h2 class="h6 fw-bold mb-3">CA Firm &amp; Billing Settings</h2>
            <div class="mb-2"><label class="form-label small fw-semibold">Firm Name *</label><input type="text" name="firm_name" value="{{ $settings['firm_name'] ?? config('branding.name') }}" class="form-control form-control-sm" required></div>
            <div class="mb-2"><label class="form-label small fw-semibold">Tagline</label><input type="text" name="firm_tagline" value="{{ $settings['firm_tagline'] ?? config('branding.tagline') }}" class="form-control form-control-sm"></div>
            <div class="row g-2 mb-2">
                <div class="col-6"><label class="form-label small fw-semibold">Email</label><input type="email" name="firm_email" value="{{ $settings['firm_email'] ?? \App\Support\CountryProfile::brandEmail() }}" class="form-control form-control-sm"></div>
                <div class="col-6"><label class="form-label small fw-semibold">Phone</label><input type="text" name="firm_phone" value="{{ $settings['firm_phone'] ?? \App\Support\CountryProfile::phone() }}" class="form-control form-control-sm"></div>
            </div>
            <div class="mb-2"><label class="form-label small fw-semibold">Office Address</label><textarea name="firm_address" rows="2" class="form-control form-control-sm">{{ $settings['firm_address'] ?? \App\Support\CountryProfile::fullAddress() }}</textarea></div>
            <div class="row g-2 mb-2">
                <div class="col-6"><label class="form-label small fw-semibold">Firm Tax / Reg ID</label><input type="text" name="firm_pan" value="{{ $settings['firm_pan'] ?? '' }}" class="form-control form-control-sm"></div>
                <div class="col-6"><label class="form-label small fw-semibold">Firm {{ \App\Support\CountryProfile::taxIdLabel() }}</label><input type="text" name="firm_gstin" value="{{ $settings['firm_gstin'] ?? \App\Support\CountryProfile::taxId() }}" class="form-control form-control-sm"></div>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-3"><label class="form-label small fw-semibold">Inv Prefix</label><input type="text" name="invoice_prefix" value="{{ $settings['invoice_prefix'] ?? 'INV' }}" class="form-control form-control-sm" required></div>
                <div class="col-3"><label class="form-label small fw-semibold">CGST %</label><input type="number" step="0.01" name="default_cgst_rate" value="{{ $settings['default_cgst_rate'] ?? (\App\Support\CountryProfile::taxRate() / 2) }}" class="form-control form-control-sm" required></div>
                <div class="col-3"><label class="form-label small fw-semibold">SGST %</label><input type="number" step="0.01" name="default_sgst_rate" value="{{ $settings['default_sgst_rate'] ?? (\App\Support\CountryProfile::taxRate() / 2) }}" class="form-control form-control-sm" required></div>
                <div class="col-3"><label class="form-label small fw-semibold">IGST / {{ \App\Support\CountryProfile::taxLabel() }} %</label><input type="number" step="0.01" name="default_igst_rate" value="{{ $settings['default_igst_rate'] ?? \App\Support\CountryProfile::taxRate() }}" class="form-control form-control-sm" required></div>
            </div>
            <button type="submit" class="btn btn-sm btn-primary w-100">Save Firm Settings</button>
        </form>

        <div class="ca-card p-3">
            <h2 class="h6 fw-bold mb-2">WhatsApp Business API Integration Status</h2>
            <p class="small text-muted mb-2">Configure <code>WHATSAPP_ENABLED=true</code>, <code>WHATSAPP_PHONE_NUMBER_ID</code>, and <code>WHATSAPP_ACCESS_TOKEN</code> in <code>.env</code> to enable live Cloud API delivery.</p>
            @if($whatsAppConfigured)
                <span class="badge badge-soft-success">Connected &amp; Enabled</span>
            @else
                <span class="badge badge-soft-warning">Credentials Not Configured (Safe Logging Mode)</span>
            @endif
        </div>
    </div>

    <div class="col-lg-7">
        <div class="ca-card overflow-hidden">
            <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h6 fw-bold mb-0">System Audit Trail</h2>
                <form method="GET" action="{{ route('settings.index') }}" class="d-flex flex-wrap gap-1 align-items-center">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 150px;" placeholder="Search logs...">
                    <select name="module" class="form-select form-select-sm" style="width: 130px;">
                        <option value="">All Modules</option>
                        @foreach($logModules as $mod)
                            <option value="{{ $mod }}" @selected(request('module') === $mod)>{{ ucfirst($mod) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                    @if(request('search') || request('module'))
                        <a href="{{ route('settings.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Timestamp</th><th>User</th><th>Module</th><th>Description</th></tr></thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="small text-nowrap">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                                <td class="small fw-medium">{{ $log->user?->name ?? 'System' }}</td>
                                <td><span class="badge badge-soft-info">{{ ucfirst($log->module) }}</span></td>
                                <td class="small">{{ $log->description }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No audit logs recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())<div class="p-3 border-top">{{ $logs->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection

