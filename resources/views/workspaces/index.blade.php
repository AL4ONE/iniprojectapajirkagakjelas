<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workspaces</title>

    <link href="{{asset("/templates/bootstrap/css/bootstrap.min.css")}}" rel="stylesheet">

    <style>
        body {
            background-color: #0f172a;
        }

        .card-custom {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
        }

        .table {
            color: #e2e8f0;
        }

        .table thead {
            color: #94a3b8;
        }

        .table tbody tr {
            border-color: #334155;
        }

        .btn-custom {
            background-color: #6366f1;
            border: none;
        }

        .btn-custom:hover {
            background-color: #4f46e5;
        }

        .btn-outline-light {
            border-color: #475569;
            color: #cbd5f5;
        }

        .btn-outline-light:hover {
            background-color: #334155;
        }

        .page-link {
            background-color: #1e293b;
            border: 1px solid #334155;
            color: #cbd5f5;
        }

        .page-link:hover {
            background-color: #334155;
            color: #ffffff;
        }

        .page-item.active .page-link {
            background-color: #6366f1;
            border-color: #6366f1;
            color: white;
        }

        .page-item.disabled .page-link {
            background-color: #1e293b;
            color: #64748b;
            border-color: #334155;
        }
    </style>
</head>

<body class="text-light">

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Workspaces</h3>
        <a href="{{ route('workspaces.create') }}" class="btn btn-custom text-white">+ Create Workspace</a>
    </div>

    <!-- Table -->
    <div class="card card-custom p-4 shadow-sm">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="border-0">Name</th>
                    <th class="border-0">Description</th>
                    <th class="border-0 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($workspaces as $workspace)
                    <tr class="border-top">
                        <td>
                            <div class="fw-semibold">{{ $workspace->name }}</div>
                            <small class="text-secondary">Workspace</small>
                        </td>
                        <td class="text-secondary">
                            {{ $workspace->description ?? '-' }}
                        </td>
                        <td class="text-end">
                            <a href="{{ route('workspaces.show', $workspace) }}" class="btn btn-sm btn-outline-light me-1">View</a>
                            <a href="{{ route('workspaces.edit', $workspace) }}" class="btn btn-sm btn-outline-light me-1">Edit</a>
                            <form action="{{ route('workspaces.destroy', $workspace) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this workspace?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-secondary">
                            No workspace data found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

    <!-- Bootstrap JS -->
    <script src="/templates/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
