<!DOCTYPE html>
<html>
<head>
    <title>Add Lead</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <nav class="mb-4">
        <a href="index.php" class="btn btn-primary">Add Lead</a>
        <a href="statuses.php" class="btn btn-secondary">Statuses</a>
    </nav>

    <h2>Create Lead</h2>

    <form action="addlead.php" method="POST">

        <div class="mb-3">
            <input
                type="text"
                name="firstName"
                class="form-control"
                placeholder="First Name"
                required>
        </div>

        <div class="mb-3">
            <input
                type="text"
                name="lastName"
                class="form-control"
                placeholder="Last Name"
                required>
        </div>

        <div class="mb-3">
            <input
                type="text"
                name="phone"
                class="form-control"
                placeholder="Phone"
                required>
        </div>

        <div class="mb-3">
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Email"
                required>
        </div>

        <button class="btn btn-success">
            Send
        </button>

    </form>

</div>

</body>
</html>