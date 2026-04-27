<?php
require_once 'config/Database.php';
$database = new Database();
$db = $database->getConnection();

// Lógica para registrar producto
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO products (name, price, stock) VALUES (:name, :price, :stock)";
    $stmt = $db->prepare($sql);
    $stmt->execute([':name' => $_POST['name'], ':price' => $_POST['price'], ':stock' => $_POST['stock']]);
    header("Location: productos.php");
}

$products = $db->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Productos - UPSJB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Registrar Nuevo Producto</h2>
                <a href="index.php" class="btn btn-primary text-white">Volver a Pedidos</a>
            </div>
            <div class="card-body">
                <form method="POST" class="mb-4">
                    <label class="form-label">Nombre del Producto:</label>
                    <input type="text" name="name" class="form-control mb-2" placeholder="Ej: Teclado" required>
                    <label class="form-label">Precio (S/):</label>
                    <input type="number" step="0.01" name="price" class="form-control mb-2" placeholder="0.00" required>
                    <label class="form-label">Stock:</label>
                    <input type="number" name="stock" class="form-control mb-3" placeholder="0" required>
                    <button type="submit" class="btn btn-success w-100">Registrar Producto</button>
                </form>

                <hr>
                <h4 class="mb-3">Lista de Productos Registrados</h4>
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= $p['name'] ?></td>
                            <td>S/ <?= number_format($p['price'], 2) ?></td>
                            <td><?= $p['stock'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>