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

    .page-title h3 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.3rem;
    }

    .page-title p {
        color: #64748b;
        margin: 0;
    }

    .form-card {
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 14px;
        padding: 1.5rem;
        margin-top: 1.5rem;
    }

    label {
        font-weight: 500;
        color: #334155;
        margin-bottom: 0.4rem;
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

    .btn-group-custom {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }
</style>

<div class="container-xxl page-wrapper">

    <div class="page-title">
        <h3>Edit Category</h3>
        <p>Update category information</p>
    </div>

    <div class="form-card">

        <form action="{{ route('category.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Category Name</label>
                <input type="text" name="category_name" class="form-control"
                    value="{{ old('category_name', $category->category_name) }}">
            </div>

            <div class="mb-3">
                <label>Division PJ</label>

                <select name="division_pj" class="form-select">

                    <option value="SARPRAS" {{ $category->division_pj == 'SARPRAS' ? 'selected' : '' }}>
                        SARPRAS
                    </option>

                    <option value="TATA USAHA" {{ $category->division_pj == 'TATA USAHA' ? 'selected' : '' }}>
                        TATA USAHA
                    </option>

                    <option value="TEFA" {{ $category->division_pj == 'TEFA' ? 'selected' : '' }}>
                        TEFA
                    </option>

                </select>
            </div>

            <div class="btn-group-custom">

                <button type="submit" class="btn btn-primary px-3">
                    Update
                </button>

                <a href="{{ route('category.index') }}" class="btn btn-danger px-3">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>