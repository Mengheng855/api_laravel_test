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
        <form action="{{route('register')}}" method="post">
            <h1>Register</h1>
            @csrf
            <div class="form-group">
                <label for="" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your name">
            </div>
            <div class="form-group">
                <label for="" class="form-label">Email</label>
                <input type="text" name="email" class="form-control" placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label for="" class="form-label">Password</label>
                <input type="password"  name="password" class="form-control" placeholder="Enter your Password">
            </div>
            <p class="mt-2">Already have account?<a href="/">Login</a></p>
            <div class="btn">
                <button class="btn btn-primary">Register</button>
            </div>
        </form>
    </div>
</body>
</html>