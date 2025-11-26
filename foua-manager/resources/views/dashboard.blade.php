<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
</head>
<body>
    Welcome, {{ Auth::user()->name }}
    <br>
    <a href="{{ route('logout') }}">Se deconnecter</a>
</body>
</html>
