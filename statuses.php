<?php

$dateFrom = $_GET['date_from']
    ?? date('Y-m-d 00:00:00', strtotime('-30 days'));

$dateTo = $_GET['date_to']
    ?? date('Y-m-d 23:59:59');

require 'getstatuses.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Statuses</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <nav class="mb-4">
        <a href="index.php" class="btn btn-primary">Add Lead</a>
        <a href="statuses.php" class="btn btn-secondary">Statuses</a>
    </nav>

    <form method="GET" class="row g-3 mb-4">

        <div class="col-md-4">
            <input
                type="datetime-local"
                name="date_from"
                class="form-control">
        </div>

        <div class="col-md-4">
            <input
                type="datetime-local"
                name="date_to"
                class="form-control">
        </div>

        <div class="col-md-2">
            <button class="btn btn-success">
                Filter
            </button>
        </div>

    </form>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Status</th>
                <th>FTD</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($statuses as $lead): ?>

            <tr>
                <td><?= htmlspecialchars($lead['id']) ?></td>
                <td><?= htmlspecialchars($lead['email']) ?></td>
                <td><?= htmlspecialchars($lead['status']) ?></td>
                <td><?= htmlspecialchars($lead['ftd']) ?></td>
            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

</body>
</html>