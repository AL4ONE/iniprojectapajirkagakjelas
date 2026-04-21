<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Tokens</title>

    <!-- Bootstrap CSS -->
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

        .badge-active {
            background-color: #22c55e;
        }

        .badge-revoked {
            background-color: #ef4444;
        }

        .btn-outline-light {
            border-color: #475569;
            color: #cbd5f5;
        }

        .btn-outline-light:hover {
            background-color: #334155;
        }

        .form-control {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: #e2e8f0;
        }

        .form-control::placeholder {
            color: #64748b;
        }

        .form-control:focus {
            background-color: #0f172a;
            color: #e2e8f0;
            border-color: #6366f1;
            box-shadow: none;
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
            <div>
                <h3 class="mb-0">API Tokens</h3>
                <small class="text-secondary">Manage your API tokens</small>
            </div>
            <button class="btn btn-custom text-white">+ Create Token</button>
        </div>

        <div class="card card-custom p-3 mb-4 shadow-sm" style="max-width: 300px;">
            <label class="form-label mb-2">Search Token</label>
            <input class="form-control" placeholder="Enter token name...">
        </div>

        <!-- Table -->
        <div class="card card-custom p-4 shadow-sm">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="border-0">Name</th>
                        <th class="border-0">Workspace</th>
                        <th class="border-0">Status</th>
                        <th class="border-0">Created At</th>
                        <th class="border-0 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>

                    <tr class="border-top">
                        <td>
                            <div class="fw-semibold">Token A</div>
                        </td>
                        <td class="text-secondary">
                            AI Research
                        </td>
                        <td>
                            <span class="badge badge-active">Active</span>
                        </td>
                        <td class="text-secondary">
                            2026-01-05
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-light me-1">View</button>
                            <button class="btn btn-sm btn-outline-danger">Revoke</button>
                        </td>
                    </tr>

                    <tr class="border-top">
                        <td>
                            <div class="fw-semibold">Token B</div>
                        </td>
                        <td class="text-secondary">
                            Image Generation
                        </td>
                        <td>
                            <span class="badge badge-revoked">Revoked</span>
                        </td>
                        <td class="text-secondary">
                            2026-01-06
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-light me-1">View</button>
                            <button class="btn btn-sm btn-outline-danger" disabled>Revoke</button>
                        </td>
                    </tr>

                    <tr class="border-top">
                        <td>
                            <div class="fw-semibold">Token C</div>
                        </td>
                        <td class="text-secondary">
                            Testing Workspace
                        </td>
                        <td>
                            <span class="badge badge-active">Active</span>
                        </td>
                        <td class="text-secondary">
                            2026-01-10
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-light me-1">View</button>
                            <button class="btn btn-sm btn-outline-danger">Revoke</button>
                        </td>
                    </tr>

                    <!-- EMPTY STATE -->
                    <!--
                    <tr>
                        <td colspan="6" class="text-center text-secondary">
                            No tokens data found
                        </td>
                    </tr>
                    -->

                </tbody>
            </table>

            <nav class="mt-4">
                <ul class="pagination justify-content-end">
                    <li class="page-item disabled">
                        <a class="page-link">Previous</a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link">1</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link">Next</a>
                    </li>
                </ul>
            </nav>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="/templates/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
