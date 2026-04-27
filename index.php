<?php
require_once 'config/Database.php';
$database = new Database();
$db = $database->getConnection();

// Consulta de Pedidos
$query = "SELECT * FROM orders ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Pedidos - UPSJB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">SISTEMA UPSJB</a>
            <div class="navbar-nav">
                <a class="nav-link active" href="index.php">Pedidos</a>
                <a class="nav-link" href="productos.php">Productos</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Sistema de Gestión de Pedidos</h3>
            </div>
            <div class="card-body">
                <form action="create.php" method="POST" class="row g-3 mb-4">
                    <div class="col-md-5">
                        <input type="number" name="customer_id" class="form-control" placeholder="ID Cliente" required>
                    </div>
                    <div class="col-md-5">
                        <input type="number" step="0.01" name="total" class="form-control" placeholder="Total S/" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">Registrar</button>
                    </div>
                </form>

                <table class="table table-bordered align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['customer_id'] ?></td>
                            <td><?= number_format($row['total'], 2) ?></td>
                            <td><span class="badge bg-info text-dark"><?= $row['status'] ?></span></td>
                            <td>
                                <form action="update.php" method="GET" class="d-flex gap-2">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="verified">Verified</option>
                                        <option value="picking">Picking</option>
                                        <option value="packed">Packed</option>
                                        <option value="shipped">Shipped</option>
                                    </select>
                                    <button type="submit" class="btn btn-danger btn-sm">Actualizar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>