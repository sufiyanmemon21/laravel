<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

  
    <h1>Insert Data</h1>

    <form action="{{url('register-student')}}" method="post">
      @csrf
      <input type="text" placeholder="Enter your name" class="form-control mt-3" name="name">
      <input type="email" placeholder="Enter your email" class="form-control mt-3" name="email">
      <input type="password" placeholder="Enter your password" class="form-control mt-3" name="pass">
      <input type="text" placeholder="Enter your address" class="form-control mt-3" name="address">
    </form>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
