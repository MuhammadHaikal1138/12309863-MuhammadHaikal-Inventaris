<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.0.96/css/materialdesignicons.min.css" rel="stylesheet">

<style>
    body {
        background-color: #eef2f7;
        font-family: 'Inter', sans-serif;
    }

    .page-wrapper {
        padding: 2rem;
    }

    /* TITLE AREA */
    .page-title h1 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #1e293b;
    }

    .page-title p {
        color: #64748b;
        margin: 0;
    }

    /* CARD */
    .form-card {
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 14px;
        padding: 1.5rem;
    }

    .card-header-custom {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 1rem;
    }

    /* FORM */
    label {
        font-weight: 500;
        color: #334155;
    }

    .form-control,
    .form-select {
        border-radius: 8px;
        border: 1px solid #dbe2ea;
        box-shadow: none !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    /* BUTTON */
    .btn-primary {
        background-color: #2563eb;
        border: none;
        border-radius: 8px;
    }

    .btn-primary:hover {
        background-color: #1d4ed8;
    }

    .btn-secondary {
        border-radius: 8px;
    }

    /* ERROR */
    .text-danger {
        font-size: 0.85rem;
    }
</style>

<div class="container-xxl page-wrapper">

    <!-- HEADER -->
    <div class="page-title mb-4">
        <h1>Categories</h1>
        <p>Add, update, delete categories</p>
    </div>

    <!-- FORM CARD -->
    <div class="form-card">

        <div class="card-header-custom">
            Add New Category
        </div>

        <form action="{{ route('category.store') }}" method="POST">
            @csrf

            <!-- NAME -->
            <div class="mb-3 row align-items-center">
                <label class="col-sm-2 col-form-label">Name</label>

                <div class="col-sm-10">
                    <input type="text" name="category_name" value="{{ old('category_name') }}"
                        class="form-control @error('category_name') is-invalid @enderror">

                    @error('category_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <!-- DIVISION -->
            <div class="mb-4 row align-items-center">
                <label class="col-sm-2 col-form-label">Division PJ</label>

                <div class="col-sm-10">
                    <select name="division_pj" class="form-select @error('division_pj') is-invalid @enderror">

                        <option value="SARPRAS">Sarpras</option>
                        <option value="TATA USAHA">Tata Usaha</option>
                        <option value="TEFA">TEFA</option>

                    </select>

                    @error('division_pj')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <!-- BUTTON -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary d-flex align-items-center gap-1 px-3">
                    Save
                </button>

                <a href="{{ route('category.index') }}" class="btn btn-secondary px-3">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>