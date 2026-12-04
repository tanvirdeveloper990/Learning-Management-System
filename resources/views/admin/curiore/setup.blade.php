@extends('admin.layouts.app')

@section('title', 'Courier Setup')

@section('content')
<style>
    :root {
        --p1: #1B3A6B;
        --p2: #2563eb;
        --p3: #eff6ff;
        --border: #e5e7eb;
        --muted: #6b7280;
        --green: #059669;
    }

    .cr-page { background: #f3f4f6; min-height: 100vh; padding: 32px 0; }
    .cr-wrap { max-width: 760px; margin: 0 auto; padding: 0 16px; }

    .cr-header { margin-bottom: 22px; }
    .cr-title { font-size: 21px; font-weight: 800; color: #1a1a2e; display: flex; align-items: center; gap: 10px; }
    .cr-title-icon {
        width: 38px; height: 38px; border-radius: 11px;
        background: linear-gradient(135deg, var(--p1), #0f2547);
        display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px;
    }
    .cr-subtitle { font-size: 12.5px; color: var(--muted); margin-top: 4px; margin-left: 50px; }

    .cr-card {
        background: #fff; border: 1px solid var(--border); border-radius: 16px;
        overflow: hidden; box-shadow: 0 4px 20px rgba(15,23,42,.05);
    }
    .cr-card-head {
        background: linear-gradient(120deg, #1B3A6B 0%, #0f2547 100%);
        padding: 20px 24px; display: flex; align-items: center; gap: 14px; position: relative; overflow: hidden;
    }
    .cr-card-head::after {
        content: ''; position: absolute; right: -30px; top: -30px; width: 130px; height: 130px;
        border-radius: 50%; background: rgba(255,255,255,.06);
    }
    .cr-logo-badge {
        width: 46px; height: 46px; border-radius: 13px; background: rgba(255,255,255,.15);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0; position: relative; z-index: 1;
    }
    .cr-logo-badge i { color: #fff; font-size: 19px; }
    .cr-card-head h5 { color: #fff; font-weight: 700; font-size: 16px; margin: 0; position: relative; z-index: 1; }
    .cr-card-head p { color: rgba(255,255,255,.65); font-size: 12px; margin: 2px 0 0; position: relative; z-index: 1; }
    .cr-status-pill {
        margin-left: auto; background: rgba(255,255,255,.15); color: #fff; font-size: 11px; font-weight: 700;
        padding: 5px 12px; border-radius: 20px; display: flex; align-items: center; gap: 6px; position: relative; z-index: 1;
    }
    .cr-status-dot { width: 6px; height: 6px; border-radius: 50%; background: #34d399; }

    .cr-card-body { padding: 26px 24px; }

    .cr-field { margin-bottom: 18px; }
    .cr-label { display: block; font-size: 12px; font-weight: 700; color: #374151; margin-bottom: 7px; text-transform: uppercase; letter-spacing: .03em; }
    .cr-label .req { color: #dc2626; }
    .cr-input-wrap { position: relative; }
    .cr-input-wrap i.field-icon {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 13px;
    }
    .cr-input {
        width: 100%; border: 1.5px solid var(--border); border-radius: 10px;
        padding: 11px 14px 11px 40px; font-size: 13.5px; color: #111827; background: #fafbfc;
        transition: all .15s ease-in-out;
    }
    .cr-input:focus {
        outline: none; border-color: var(--p2); background: #fff;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }
    .cr-help { font-size: 11px; color: var(--muted); margin-top: 5px; }

    .cr-footer {
        display: flex; justify-content: flex-end; gap: 10px; padding-top: 20px;
        border-top: 1px solid var(--border); margin-top: 6px;
    }
    .cr-btn-save {
        background: linear-gradient(135deg, var(--p1), #0f2547); color: #fff; border: none;
        border-radius: 10px; padding: 11px 24px; font-size: 13.5px; font-weight: 700;
        display: inline-flex; align-items: center; gap: 8px; transition: opacity .15s;
    }
    .cr-btn-save:hover { opacity: .92; color: #fff; }

    .cr-info-banner {
        display: flex; align-items: flex-start; gap: 10px; background: var(--p3);
        border: 1px solid #bfdbfe; border-radius: 12px; padding: 12px 16px; margin-bottom: 20px; font-size: 12.5px; color: #1e40af;
    }
    .cr-info-banner i { color: var(--p2); font-size: 14px; margin-top: 1px; }
</style>

<div class="cr-page">
<div class="cr-wrap">

    <div class="cr-header">
        <div class="cr-title">
            <span class="cr-title-icon"><i class="fas fa-truck-fast"></i></span>
            Courier Setup
        </div>
        <p class="cr-subtitle">Manage your courier service integration credentials</p>
    </div>

    {{-- Info banner --}}
    <div class="cr-info-banner">
        <i class="fas fa-circle-info"></i>
        <span>Only <b>SteadFast</b> courier is currently active for this store. Other courier integrations are hidden.</span>
    </div>

    {{-- ═══════════ SteadFast Card (Active) ═══════════ --}}
    <div class="cr-card">
        <div class="cr-card-head">
            <div class="cr-logo-badge"><i class="fas fa-box"></i></div>
            <div>
                <h5>SteadFast Courier</h5>
                <p>Delivery & fulfillment integration</p>
            </div>
            <div class="cr-status-pill">
                <span class="cr-status-dot"></span> Active
            </div>
        </div>

        <div class="cr-card-body">
            <form method="POST" action="{{ route('admin.stredfast.update', $stredfast->id) }}">
                @csrf

                <div class="cr-field">
                    <label class="cr-label">API Base URL <span class="req">*</span></label>
                    <div class="cr-input-wrap">
                        <i class="fas fa-link field-icon"></i>
                        <input type="text" name="url" value="{{ old('url', $stredfast->url) }}"
                            class="cr-input" placeholder="https://portal.steadfast.com.bd/api/v1" required>
                    </div>
                    <p class="cr-help">The base endpoint URL provided by SteadFast for API requests.</p>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="cr-field mb-0">
                            <label class="cr-label">API Key <span class="req">*</span></label>
                            <div class="cr-input-wrap">
                                <i class="fas fa-key field-icon"></i>
                                <input type="text" name="api_key" value="{{ old('api_key', $stredfast->api_key) }}"
                                    class="cr-input" placeholder="Enter API Key" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="cr-field mb-0">
                            <label class="cr-label">Secret Key <span class="req">*</span></label>
                            <div class="cr-input-wrap">
                                <i class="fas fa-lock field-icon"></i>
                                <input type="text" name="secret_key" value="{{ old('secret_key', $stredfast->secret_key) }}"
                                    class="cr-input" placeholder="Enter Secret Key" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cr-footer">
                    <button type="submit" class="cr-btn-save">
                        <i class="fas fa-check"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══════════ Other couriers — hidden per configuration ═══════════
         Pathao, REDX, Curiore cards removed from view. If needed again later,
         restore the original blocks below (kept commented for reference).
    ================================================================= --}}
    {{--
    <div class="card shadow-lg border-0 rounded-4 mb-5">
        <div class="card-header bg-gradient-purple text-white">
            <h5 class="mb-0">Update Pathao courier</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.pathau.update', $pathau->id) }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">API Base URL <span class="text-danger">*</span></label>
                        <input type="text" name="api_key" value="{{ old('api_key', $pathau->api_key) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Store ID <span class="text-danger">*</span></label>
                        <input type="text" name="store_id" value="{{ old('store_id', $pathau->store_id) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Client ID <span class="text-danger">*</span></label>
                        <input type="text" name="client_id" value="{{ old('client_id', $pathau->client_id) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Client Secret <span class="text-danger">*</span></label>
                        <input type="text" name="secret_key" value="{{ old('secret_key', $pathau->secret_key) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Client Email <span class="text-danger">*</span></label>
                        <input type="email" name="client_email" value="{{ old('client_email', $pathau->client_email) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Client Password <span class="text-danger">*</span></label>
                        <input type="text" name="client_password" value="{{ old('client_password', $pathau->client_password) }}" class="form-control" required>
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn text-white bg-gradient-purple">Update Pathao</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-lg border-0 rounded-4 mb-5">
        <div class="card-header bg-gradient-purple text-white">
            <h5 class="mb-0">Update REDX courier</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.redx.update', $redx->id) }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">API Base URL <span class="text-danger">*</span></label>
                        <input type="text" name="url" value="{{ old('url', $redx->url) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Store ID <span class="text-danger">*</span></label>
                        <input type="text" name="store_id" value="{{ old('store_id', $redx->store_id) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">API Token <span class="text-danger">*</span></label>
                        <input type="text" name="api_token" value="{{ old('api_token', $redx->api_token) }}" class="form-control" required>
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn text-white bg-gradient-purple">Update REDX</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-lg border-0 rounded-4 mb-5">
        <div class="card-header bg-gradient-purple text-white">
            <h5 class="mb-0">Update Curiore</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.curiores.update', $curiore->id) }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">API Base URL <span class="text-danger">*</span></label>
                        <input type="text" name="url" value="{{ old('url', $curiore->url) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">API Key <span class="text-danger">*</span></label>
                        <input type="text" name="api_key" value="{{ old('api_key', $curiore->api_key) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Secret Key <span class="text-danger">*</span></label>
                        <input type="text" name="secret_key" value="{{ old('secret_key', $curiore->secret_key) }}" class="form-control" required>
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn text-white bg-gradient-purple">Update Curiore</button>
                </div>
            </form>
        </div>
    </div>
    --}}

</div>
</div>

@endsection