<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artisan Commands</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Artisan Commands</h1>
        <ul class="list-group">
            <li class="list-group-item">
                <a href="{{ url('migrate') }}" target="_blank">Run Migrations</a>
            </li>
            <li class="list-group-item">
                <a href="{{ url('route-clear') }}" target="_blank">Clear Routes</a>
            </li>

               <li class="list-group-item">
                <a href="{{ url('view-clear') }}" target="_blank">Clear View</a>
            </li>
            <li class="list-group-item">
                <a href="{{ url('clear-cache') }}" target="_blank">Clear Cache</a>
            </li>
            <li class="list-group-item">
                <a href="{{ url('optimize-clear') }}" target="_blank">Optimize Clear</a>
            </li>
            <li class="list-group-item">
                <a href="{{ url('key-generate') }}" target="_blank">Generate Key</a>
            </li>
            <li class="list-group-item">
                <a href="{{ url('storage-link') }}" target="_blank">Storage Link</a>
            </li>
            <li class="list-group-item">
                <a href="{{ url('db-seed') }}" target="_blank">Seed Database</a>
            </li>

              <li class="list-group-item">
                <a href="{{ url('/') }}" >Login</a>
            </li>
        </ul>
    </div>
</body>
</html>
