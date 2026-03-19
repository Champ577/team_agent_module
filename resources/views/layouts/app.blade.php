<!DOCTYPE html>
<html>
<head>
<title>Team Agent Module</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 px-3">
    <a class="navbar-brand" href="#">Dashboard</a>

    <div class="ms-auto d-flex gap-2">
        <a href="{{ route('teams.index') }}" class="btn btn-outline-primary btn-sm">Teams</a>
        <a href="{{ route('agents.index') }}" class="btn btn-outline-success btn-sm">Agents</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>
@yield('content')
</div>
<script>
    setTimeout(function() {
        let alert = document.getElementById('success-alert');
        if (alert) {
            alert.style.display = 'none';
        }
    }, 3000); // 3000ms = 3 seconds
    setTimeout(function() {
        let alert = document.getElementById('alert-danger');
        if (alert) {
            alert.style.display = 'none';
        }
    }, 3000); // 3000ms = 3 seconds
</script>
</body>
</html>