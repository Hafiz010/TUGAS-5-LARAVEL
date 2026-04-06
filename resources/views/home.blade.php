<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body text-center">

            <h3>Selamat Datang</h3>
            <h4 class="text-primary">{{ $user->name }}</h4>

            <a href="/logout" class="btn btn-danger mt-3">Logout</a>

        </div>
    </div>

</div>

</body>
</html>