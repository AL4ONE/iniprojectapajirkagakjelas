<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="{{asset("/templates/bootstrap/css/bootstrap.min.css")}}" rel="stylesheet">
    <style>
        body {
            background: #0f172a
        }

        .card-custom {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px
        }

        .form-control {
            background: #0f172a;
            border: 1px solid #334155;
            color: #e2e8f0
        }

        .form-control:focus {
            border-color: #6366f1;
            box-shadow: none
        }

        .btn-custom {
            background: #6366f1;
            border: none
        }
    </style>
</head>

<body class="text-light">
    <div class="container d-flex vh-100 justify-content-center align-items-center">
        <div class="card card-custom p-4 shadow" style="width:360px">
            <h4 class="text-center mb-4">Login</h4>
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input class="form-control mb-3" placeholder="Email" name="email" value="{{ old('email') }}">
                <input type="password" class="form-control mb-3" placeholder="Password" name="password">
                <button class="btn btn-custom w-100 text-white">Login</button>
            </form>
        </div>
    </div>
</body>

</html>
