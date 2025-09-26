<?php ?>
<form action="insertar_clientes.php" method="POST" class="form-group">
  <label for="n_socio">N° Socio:</label>
  <input type="text" name="n_socio"><br>

  <label for="nombre">Nombre:</label>
  <input type="text" name="nombre" required><br>

  <label for="apellido">Apellido:</label>
  <input type="text" name="apellido" required><br>

  <label for="rut">RUT:</label>
  <input type="text" name="rut" required><br>

  <label for="password">Contraseña:</label>
  <input type="password" name="password" required><br>

  <label for="tipo_user">Tipo de Usuario:</label>
  <select name="tipo_user" required>
    <option value="socio">socio</option>
    <option value="usuario">usuario</option>
    <option value="operario">Operario</option>
  </select><br>

  <button type="submit">Registrar</button>
</form>

