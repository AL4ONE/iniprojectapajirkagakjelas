<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report</title>

    <link href="/templates/bootstrap/css/bootstrap.min.css" rel="stylesheet">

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

        .form-control,
        .form-select {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: #e2e8f0;
        }

        .form-control::placeholder {
            color: #64748b;
        }

        .form-control:focus,
        .form-select:focus {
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
            color: #fff;
        }

        .page-item.active .page-link {
            background-color: #6366f1;
            border-color: #6366f1;
        }

        .total-box {
            background-color: #0f172a;
            border: 1px solid #334155;
            border-radius: 10px;
        }
    </style>
</head>

<body class="text-light">

    <div class="container py-5">

        <!-- Header -->
        <div class="mb-4">
            <h3>Monthly Report</h3>
            <small class="text-secondary">
                View aggregated API usage by token and service
            </small>
        </div>

        <!-- Filters -->
        <div class="card card-custom p-3 mb-4 shadow-sm d-flex gap-2" style="max-width: 500px;">

            <div>
                <label class="form-label mb-1">Select Month</label>
                <input type="month" class="form-control">
            </div>

            <div>
                <label class="form-label mb-1">Workspace</label>
                <select class="form-select">
                    <option>All Workspaces</option>
                    <option>AI Research</option>
                    <option>Image Generation</option>
                </select>
            </div>

            <button class="btn btn-primary mt-2">Apply</button>
        </div>

        <!-- Report Table -->
        <div class="card card-custom p-4 shadow-sm">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="border-0">Token</th>
                        <th class="border-0">Workspace</th>
                        <th class="border-0">Service</th>
                        <th class="border-0">Total Duration</th>
                        <th class="border-0">Cost / Second</th>
                        <th class="border-0">Total Cost</th>
                    </tr>
                </thead>
                <tbody>

                    <tr class="border-top">
                        <td class="fw-semibold">Token A</td>
                        <td class="text-secondary">AI Research</td>
                        <td>text</td>
                        <td>120</td>
                        <td class="text-secondary">0.02</td>
                        <td class="fw-semibold">2.40</td>
                    </tr>

                    <tr class="border-top">
                        <td class="fw-semibold">Token A</td>
                        <td class="text-secondary">AI Research</td>
                        <td>image</td>
                        <td>50</td>
                        <td class="text-secondary">0.03</td>
                        <td class="fw-semibold">1.50</td>
                    </tr>

                    <tr class="border-top">
                        <td class="fw-semibold">Token B</td>
                        <td class="text-secondary">Image Generation</td>
                        <td>image</td>
                        <td>200</td>
                        <td class="text-secondary">0.03</td>
                        <td class="fw-semibold">6.00</td>
                    </tr>

                    <!-- EMPTY STATE -->
                    <!--
                    <tr>
                        <td colspan="6" class="text-center text-secondary">
                            No report data found
                        </td>
                    </tr>
                    -->

                </tbody>
            </table>
        </div>

        <!-- Grand Total -->
        <div class="card card-custom p-4 mt-4 shadow-sm total-box" style="max-width: 400px;">
            <div class="d-flex justify-content-between">
                <span class="text-secondary">Grand Total</span>
                <h5 class="mb-0">9.90 credits</h5>
            </div>
        </div>

    </div>

    <script src="/templates/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
