<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1>Hello, world</h1>

    <div class="conatainer">
        <div class="row">
            <div class="col-8 mx-auto">
                
    <table class= "table table-boardered table-striped table-hover">
        <tr>
        <th>Name</th>
        <th>Email</th>
        <th>password</th>
        <th>address</th>
        </tr>

        @foreach($students as $value)

        <tr>
            <td>{{$value ->id}}</td>
            <td>{{$value ->name}}</td>
            <td>{{$value ->email}}</td>
            <td>{{$value ->password}}</td>
            <td>{{$value ->address}}</td>
        </tr>
        @endforeach
        
    </table>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
