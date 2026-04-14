@extends('layout.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.0.96/css/materialdesignicons.min.css" rel="stylesheet">

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-muted mb-0">Selamat datang Admin</p>
    </div>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary text-white rounded p-3">
                            <i class="mdi mdi-view-dashboard fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Status</div>
                            <div class="fw-semibold">Active Session</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success text-white rounded p-3">
                            <i class="mdi mdi-account fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Role</div>
                            <div class="fw-semibold">Admin</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-warning text-white rounded p-3">
                            <i class="mdi mdi-information fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">System</div>
                            <div class="fw-semibold">Inventory App</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection