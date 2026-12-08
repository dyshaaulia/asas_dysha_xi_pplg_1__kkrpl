<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="min-vh-100 d-flex justify-content-center align-items-center">

    @if($errors->any())
        <div class="alert alert-danger position-absolute top-0 w-100">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card shadow-lg p-3 bg-body-tertiary rounded" style="width: 270px;">

        <div class="card-body">
            <h5 class="card-title text-center mb-3">LOGIN</h5>

            <form method="post" action="{{ route('proses_login') }}">
                @csrf

                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">
                        Email address
                    </label>
                    <input name="email" type="email" class="form-control"
                        id="exampleInputEmail1">
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">
                        Password
                    </label>
                    <input name="password" type="password" class="form-control"
                        id="exampleInputPassword1">
                </div>

                <button class="btn btn-primary" type="submit">Masuk</button>
            </form>
        </div>
    </div>

</body>
</html>
