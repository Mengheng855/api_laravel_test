<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <div class="container mt-5 p-5 shadow">
        <form action="{{route('login')}}" method="post">
            @csrf
            <h1>Login</h1>
            <div class="form-group">
                <label for="" class="form-label">Email</label>
                <input type="text" name="email" class="form-control" placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label for="" class="form-label">Password</label>
                <input type="password"  name="password" class="form-control" placeholder="Enter your Password">
            </div>
            <p class="mt-2">Don`t have account?<a href="/register">register</a></p>
            <div class="btn">
                <button class="btn btn-primary">Login</button>
            </div>
        </form>
    </div>
</body>
</html>