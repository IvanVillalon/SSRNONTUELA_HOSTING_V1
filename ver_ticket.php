<?php
require_once __DIR__ . '/admin/conexion.php';
session_name("OPERARIO_SESSION");
date_default_timezone_set('America/Santiago');

if (!isset($_GET['ticket'])) {
    echo "Ticket no especificado.";
    exit;
}

$ticketID = intval($_GET['ticket']);
//FALTA LA TABLA TICKET PARA SOLUCIONAR ELL ERROR  ACTUAL!!!!---------------------------------<
$query = "SELECT descripcion_ticket.ID_Ticket,
descripcion_ticket.Descripcion_motivo,
descripcion_ticket.Numero_medidor,
descripcion_ticket.Fecha_inicio,
descripcion_ticket.Rut,
clientes.id,
clientes.nombre,
medidores.id AS medidor_id,
medidores.id_usuario,
medidores.n_medidor,
medidores.sector,
medidores.domicilio,
tickets.N_ticket,
tickets.Estado,
tickets.Creado,
tickets.Cerrado,
tickets.usuario
FROM descripcion_ticket
INNER JOIN medidores ON descripcion_ticket.ID_usuario = medidores.id_usuario
LEFT JOIN clientes ON descripcion_ticket.ID_usuario = clientes.id
LEFT JOIN tickets ON descripcion_ticket.ID_Ticket = tickets.N_ticket
WHERE descripcion_ticket.ID_Ticket = ?";

$stmt = mysqli_prepare($conn, $query);
if (!$stmt) {
    die("Error en la preparación de la consulta: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $ticketID);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

if($fila = mysqli_fetch_assoc($resultado)) {

    // Mostrar siempre el detalle
    echo "<p><strong>N° Ticket:</strong> " . htmlspecialchars($fila['ID_Ticket']) . "</p>";
    echo "<p><strong>Nombre Usuario:</strong> " . htmlspecialchars($fila['nombre']) . "</p>";
    echo "<p><strong>Descripción motivo:</strong> " . htmlspecialchars($fila['Descripcion_motivo']) . "</p>";
    echo "<p><strong>Fecha inicio:</strong> " . htmlspecialchars($fila['Fecha_inicio']) . "</p>";
    echo "<p><strong>Número medidor:</strong> " . htmlspecialchars($fila['Numero_medidor']) . "</p>";
    echo "<p><strong>Sector:</strong> " . htmlspecialchars($fila['sector']). "</p>"; 
    echo "<p><strong>Domicilio:</strong> " . htmlspecialchars($fila['domicilio']). "</p>"; 
    echo "<p><strong>RUT:</strong> " . htmlspecialchars($fila['Rut']) . "</p>";
    echo "<p><strong>ID Usuario:</strong> " . htmlspecialchars($fila['id']) . "</p>";
    echo "<p><strong>Cerrado:</strong> " . htmlspecialchars(($fila['Cerrado'] < 1) ? 'Sin cierre' : $fila['Cerrado']) . "</p>";
   

    if ($fila['Estado'] === 'Resuelto'|| $fila['Cerrado'] >= 1) {
        echo "<div class='alert alert-warning'>Este ticket está cerrado. No se pueden realizar cambios.</div>";
        exit();
    } else {
        // Solo mostrar el formulario si el ticket NO está cerrado
        ?>
        <form id="formEstado" method="POST" action="actualizar_estado.php">
            <input type="hidden" id="id_ticket" name="id_ticket" value="<?php echo intval($fila['ID_Ticket']); ?>">
            <input type="hidden" id="nombre" name="nombre" value="<?php echo htmlspecialchars($fila['nombre']); ?>">

            <select id="estado" name="estado" class="form-select" required>
                <option value="">Selecciona un estado</option>
                <option value="Pendiente">Pendiente</option>
                <option value="En proceso">En proceso</option>
                <option value="Resuelto">Resuelto</option>
                <option value="Anulado">Anulado</option>
            </select>

            <div id="resolucion-container" style="display: none;" class="mt-2">
                <label for="resolucion">Explicación:</label>
                <textarea id="resolucion" name="resolucion" class="form-control"></textarea>
            </div>

            <button type="submit" id="btnEnviarEstado" class="btn btn-success mt-2">Enviar</button>     
        </form>
        <?php
    }

} else {
    echo "<p>No se encontró el ticket con ID " . htmlspecialchars($ticketID) . ".</p>";
}
?>
