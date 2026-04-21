<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Token Detail</title>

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

        .text-muted-custom {
            color: #94a3b8;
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
    </style>
</head>

<body class="text-light">

    <div class="container py-5">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-0">Token Detail</h3>
                <small class="text-muted-custom">View token information</small>
            </div>
            <button class="btn btn-outline-light">Back</button>
        </div>

        <!-- Detail Card -->
        <div class="card card-custom p-4 shadow-sm" style="max-width: 600px;">

            <div class="mb-3">
                <small class="text-muted-custom">Token Name</small>
                <div class="fw-semibold">Token A</div>
            </div>

            <div class="mb-3">
                <small class="text-muted-custom">Workspace</small>
                <div>AI Research</div>
            </div>

            <div class="mb-3">
                <small class="text-muted-custom">Status</small>
                <div>
                    <span class="badge badge-active">Active</span>
                </div>
            </div>

            <div class="mb-3">
                <small class="text-muted-custom">Created At</small>
                <div>Jan 5, 2026</div>
            </div>

            <div class="mb-3">
                <small class="text-muted-custom">Revoked At</small>
                <div class="text-muted-custom">-</div>
            </div>

        </div>

    </div>

    <script src="/templates/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
