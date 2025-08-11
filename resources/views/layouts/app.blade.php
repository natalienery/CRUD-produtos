<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Meu CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; }
        .btn { padding: 8px 15px; color: white; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: #4CAF50; }
        .btn-secondary { background: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>