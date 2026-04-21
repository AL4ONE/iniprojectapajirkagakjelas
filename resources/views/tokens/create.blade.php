<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create API Token</title>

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
            background-color: #0f172a;
            color: #e2e8f0;
            border-color: #6366f1;
            box-shadow: none;
        }

        .form-label {
            color: #cbd5f5;
        }

        .btn-custom {
            background-color: #6366f1;
            border: none;
        }

        .btn-custom:hover {
            background-color: #4f46e5;
        }

        .alert-warning {
            background-color: #78350f;
            border: 1px solid #f59e0b;
            color: #fcd34d;
        }
    </style>
</head>

<body class="text-light">

    <div class="container py-5">

        <!-- Header -->
        <div class="mb-4">
            <h3>Create API Token</h3>
            <p class="text-secondary mb-0">
                Generate a new token for accessing AI services.
            </p>
        </div>

        <!-- Form -->
        <div class="card card-custom p-4 shadow-sm" style="max-width: 600px;">
            <form>

                <div class="mb-3">
                    <label class="form-label">Token Name</label>
                    <input type="text" class="form-control" placeholder="Enter token name">
                </div>

                <div class="mb-4">
                    <label class="form-label">Workspace</label>
                    <select class="form-select">
                        <option selected disabled>Select workspace</option>
                        <option>AI Research</option>
                        <option>Image Generation</option>
                        <option>Testing Workspace</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-custom text-white">
                        Generate Token
                    </button>
                </div>

            </form>
        </div>

        <div class="card card-custom p-4 mt-4 shadow-sm" style="max-width: 600px;">
            <h5 class="mb-3">API Token Generated</h5>

            <div class="mb-3">
                <label class="form-label">Your Token</label>
                <input type="text" class="form-control" value="1234567890abcdef1234567890abcdef" readonly>
            </div>

            <div class="alert alert-warning mt-3">
                This token will only be shown once. Please save it securely.
            </div>
        </div>

    </div>

    <script src="/templates/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
