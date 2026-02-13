<?php
$antiguos = $antiguos ?? [];
?>

<?php if (!empty($error)): ?>
  <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="tarjeta">
    <h2>Formulario de alta</h2>
    <form method="POST" action="index.php?accion=guardar">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($antiguos['nombre'] ?? '') ?>" required>

        <label>Email</label>
        <input type="text" name="email" value="<?= htmlspecialchars($antiguos['email'] ?? '') ?>">

        <label>Edad</label>
        <input type="number" name="edad" value="<?= htmlspecialchars($antiguos['edad'] ?? '') ?>" required>

        <button type="submit">Guardar alumno</button>
    </form>
</div>