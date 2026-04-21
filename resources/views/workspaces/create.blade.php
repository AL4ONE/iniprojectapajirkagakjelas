<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Workspace</title>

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

        .form-control,
        .form-textarea {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: #e2e8f0;
        }

        .form-control:focus,
        .form-textarea:focus {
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
        <div class="mb-4">
            <h3>Create Workspace</h3>
            <p class="text-secondary mb-0">Fill in the information below to create a new workspace.</p>
        </div>

        <!-- Form -->
        <div class="card card-custom p-4 shadow-sm" style="max-width: 600px;"  >
            <form action="{{route("workspaces.store")}}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Workspace Name</label>
                    <input type="text" class="form-control" placeholder="Enter workspace name" name="name">
                </div>

                <div class="mb-4">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" rows="4" name="description" placeholder="Optional description"></textarea>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{route("workspaces.index")}}" class="btn btn-outline-light me-2">cancel</a>
                    <button type="submit" class="btn btn-custom text-white">Create</button>
                </div>

            </form>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="/templates/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
