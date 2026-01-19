<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Todo List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="/tareas">Todo List</a>
    <a class="btn btn-sm btn-light" href="/logs">Logs</a>
    <a class="btn btn-sm btn-warning" href="/configuracion">Webhook</a>
  </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
