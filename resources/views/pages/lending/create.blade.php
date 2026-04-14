@extends('layout.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.0.96/css/materialdesignicons.min.css" rel="stylesheet">

<style>
    body {
        background: #eef2f7;
        font-family: 'Inter', sans-serif;
    }

    .page-wrap {
        padding: 2rem;
        display: flex;
        justify-content: center;
    }

    .panel {
        width: 100%;
        max-width: 900px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }

    .panel-header {
        padding: 1.3rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .panel-header h2 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        color: #0f172a;
    }

    .panel-header p {
        margin: 0;
        color: #64748b;
        font-size: 0.95rem;
    }

    .panel-body {
        padding: 1.5rem;
    }

    .field {
        margin-bottom: 1rem;
    }

    label {
        display: block;
        margin-bottom: 0.4rem;
        font-weight: 500;
        color: #334155;
    }

    .form-control,
    .form-select,
    textarea {
        width: 100%;
        padding: 0.6rem 0.75rem;
        border-radius: 10px;
        border: 1px solid #dbe2ea;
        outline: none;
    }

    .form-control:focus,
    .form-select:focus,
    textarea:focus {
        border-color: #2563eb;
    }

    .items-box {
        background: #f8fafc;
        padding: 1rem;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }

    .item-row {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
    }

    .item-row select {
        flex: 2;
    }

    .item-row input {
        flex: 1;
    }

    .btn {
        border: none;
        border-radius: 10px;
        padding: 0.55rem 1rem;
        cursor: pointer;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-secondary {
        background: #94a3b8;
        color: white;
    }

    .btn-danger {
        background: #ef4444;
        color: white;
    }

    .btn-outline {
        border: 1px solid #2563eb;
        color: #2563eb;
        background: transparent;
        margin-top: 10px;
    }

    .footer-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 1.5rem;
    }

    .error-box {
        background: #fee2e2;
        padding: 0.8rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        font-size: 0.9rem;
    }
</style>

<div class="page-wrap">

    <div class="panel">

        <div class="panel-header">
            <h2>Lendings</h2>
            <p>Create new lending record</p>
        </div>

        <form action="{{ route('lending.store') }}" method="POST">
            @csrf

            <div class="panel-body">

                @if ($errors->any())
                    <div class="error-box">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="field">
                    <label>Person Name</label>
                    <input type="text" name="person_name" value="{{ old('person_name') }}" class="form-control">
                </div>

                <!-- <div class="field">
                    <label>Staff Name</label>
                    <input type="text" name="staff_name" value="{{ old('staff_name') }}" class="form-control" required>
                </div> -->

                <div class="field">
                    <label>Items</label>

                    <div id="items-wrapper" class="items-box">

                        <div class="item-row">
                            <select name="item_id[]" class="form-select" required>
                                <option value="" disabled selected>Pilih Item</option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->item_name }} (Stock: {{ $item->total_stock - $item->total_borrowed }})
                                    </option>
                                @endforeach
                            </select>

                            <input type="number" name="total[]" class="form-control" placeholder="Qty" min="1">
                        </div>

                    </div>

                    <button type="button" class="btn btn-outline" id="add-item">
                        <i class="mdi mdi-plus"></i> Add Item
                    </button>
                </div>

                <div class="field">
                    <label>Description</label>
                    <textarea name="description" rows="3" class="form-control"></textarea>
                </div>

                <div class="footer-actions">

                    <a href="{{ route('lending.index') }}" class="btn btn-danger">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Save Lending
                    </button>

                </div>

            </div>
        </form>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        $('#add-item').click(function () {
            $('#items-wrapper').append(`
                <div class="item-row">
                    <select name="item_id[]" class="form-select" required>
                        <option value="">-- Pilih Item --</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->item_name }} (Stock: {{ $item->total_stock - $item->total_borrowed }})
                            </option>
                        @endforeach
                    </select>

                    <input type="number" name="total[]" class="form-control" placeholder="Qty" min="1">

                    <button type="button" class="btn btn-danger remove-item">
                        <i class="mdi mdi-close"></i>
                    </button>
                </div>
            `);
        });

        $(document).on('click', '.remove-item', function () {
            $(this).closest('.item-row').remove();
        });
    });
</script>

@endsection