<?php include 'base-de-datos.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Registro de ahorros</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="estilos.css" />
</head>
<body>
    <div class="app-container">
        <header>
            <h1><i class="fa-solid fa-piggy-bank"></i> Registro de ahorros</h1>
        </header>

        <main>
            <form action="base-de-datos.php" method="post" class="form">
                <?php if ($registro_para_editar): ?>
                    <input type="hidden" name="id" value="<?= $registro_para_editar['id'] ?>" />
                <?php endif; ?>

                <div class="input-group">
                    <label for="dia">Día</label>
                    <input
                        type="text"
                        id="dia"
                        name="dia"
                        placeholder="Ejemplo: Día 1"
                        required
                        value="<?= htmlspecialchars($registro_para_editar['dia'] ?? '') ?>"
                    />
                </div>

                <div class="input-group">
                    <label for="ahorro">Ahorro del día ($)</label>
                    <input
                        type="number"
                        id="ahorro"
                        name="ahorro"
                        step="0.01"
                        min="0"
                        placeholder="0.00"
                        required
                        value="<?= htmlspecialchars($registro_para_editar['ahorro'] ?? '') ?>"
                    />
                </div>

                <div class="input-group">
                    <label for="fecha">Fecha</label>
                    <input
                        type="date"
                        id="fecha"
                        name="fecha"
                        value="<?= htmlspecialchars($registro_para_editar['fecha'] ?? date('Y-m-d')) ?>"
                        required
                    />
                </div>

                <div class="buttons">
                    <?php if ($registro_para_editar): ?>
                        <button type="submit" name="actualizar" class="btn btn-primary">
                            <i class="fa-solid fa-pen-to-square"></i> Actualizar
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fa-solid fa-xmark"></i> Cancelar
                        </a>
                    <?php else: ?>
                        <button type="submit" name="guardar" class="btn btn-primary">
                            <i class="fa-solid fa-plus-circle"></i> Guardar
                        </button>
                    <?php endif; ?>
                </div>
            </form>

            <section class="summary">
                <h2>
                    Total Acumulado: <span>$<?= number_format($ahorro_total, 2) ?></span>
                </h2>
            </section>

            <section class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Día</th>
                            <th>Ahorro ($)</th>
                            <th>Fecha</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $registros->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['dia']) ?></td>
                                <td>$<?= number_format($row['ahorro'], 2) ?></td>
                                <td><?= $row['fecha'] ?></td>
                                <td>
                                    <a href="index.php?editar=<?= $row['id'] ?>" class="action-btn" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </section>
        </main>

        <footer>
            <p>© 2025 - Mi registro de ahorros personal</p>
        </footer>
    </div>
</body>
</html>
