@extends('layout.app')

@section('content')
    <style>
        body {
            background: #f1f5f9;
            font-family: 'Inter', sans-serif;
        }

        .page-wrap {
            padding: 2rem;
        }

        .header-title {
            margin-bottom: 1.5rem;
        }

        .header-title h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .header-title p {
            margin: 0;
            color: #64748b;
            font-size: 0.95rem;
        }

        .panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.2rem;
        }

        .panel-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-success {
            border-radius: 8px;
            font-size: 0.9rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        table thead {
            background: #f8fafc;
        }

        table th {
            text-align: left;
            padding: 0.9rem;
            color: #334155;
            font-weight: 600;
            border-bottom: 1px solid #e2e8f0;
        }

        table td {
            padding: 0.9rem;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
        }

        .action-box {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: none;
        }

        .btn-edit {
            background: #2563eb;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-edit:hover,
        .btn-danger:hover {
            opacity: 0.9;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 2rem;
        }
    </style>

    <div class="page-wrap">

        <div class="header-title">
            <h2>Items</h2>
            <p>Manage inventory items</p>
        </div>

        <div class="panel">

            <div class="panel-top">
                <div>
                    <h5 class="mb-0">Item List</h5>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('item.export') }}" class="btn btn-success">
                        Export Excel
                    </a>
                    <a href="{{ route('item.create') }}" class="btn btn-primary">
                        Add Item
                    </a>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Name</th>
                        <th>Total</th>
                        <th>Repair</th>
                        <th>Lending</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->category->category_name ?? '-' }}</td>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->total_stock }}</td>
                            <td>{{ $item->total_repaired ?? "-" }}</td>
                            <td>{{ $item->total_borrowed}}</td>

                            <td>
                                <div class="action-box">

                                    <a href="{{ route('item.edit', $item->id) }}" class="btn btn-warning btn-md">
                                        Edit
                                    </a>

                                    <button type="button" class="btn btn-md btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $item->id }}">
                                        Delete
                                    </button>

                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Confirm Delete</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        Delete <b>{{ $item->item_name }}</b>?
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            Cancel
                                        </button>

                                        <form action="{{ route('item.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="7" class="empty">No data available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
@endsection