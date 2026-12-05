<?php
include("conexion.php");
$mensaje_estado = "Sistema conectado y listo.";

// 1. INSERCIÓN (INSERT)
if (isset($_POST['btn_guardar'])) {
    $cliente = $_POST['cliente'];
    $bebida = $_POST['bebida'];
    $tamano = $_POST['tamano'];
    $sucursal = $_POST['sucursal'];
    $extras = isset($_POST['extras']) ? implode(", ", $_POST['extras']) : "Ninguno";

    $sql = "INSERT INTO pedidos (cliente, bebida, tamano, extras, sucursal) 
            VALUES ('$cliente', '$bebida', '$tamano', '$extras', '$sucursal')";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje_estado = "Última acción: Pedido registrado con éxito.";
        echo "<script>alert('¡Pedido de Starbucks guardado correctamente!');</script>";
    }
}

// 2. ELIMINACIÓN (DELETE)
if (isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];
    mysqli_query($conexion, "DELETE FROM pedidos WHERE id = $id_eliminar");
    $mensaje_estado = "Última acción: Pedido #$id_eliminar eliminado.";
    echo "<script>alert('Pedido eliminado de la base de datos'); window.location='index.php';</script>";
}

// PREPARAR DATOS PARA MODIFICAR
$edit_id = ""; $edit_cliente = ""; $edit_bebida = ""; $edit_tamano = "Grande"; $edit_sucursal = "";
if (isset($_GET['editar'])) {
    $edit_id = $_GET['editar'];
    $res_edit = mysqli_query($conexion, "SELECT * FROM pedidos WHERE id = $edit_id");
    if ($fila_edit = mysqli_fetch_assoc($res_edit)) {
        $edit_cliente = $fila_edit['cliente'];
        $edit_bebida = $fila_edit['bebida'];
        $edit_tamano = $fila_edit['tamano'];
        $edit_sucursal = $fila_edit['sucursal'];
        $mensaje_estado = "Modo edición activo para el pedido #$edit_id";
    }
}

// 3. MODIFICACIÓN (UPDATE)
if (isset($_POST['btn_actualizar'])) {
    $id = $_POST['id_pedido'];
    $cliente = $_POST['cliente'];
    $bebida = $_POST['bebida'];
    $tamano = $_POST['tamano'];
    $sucursal = $_POST['sucursal'];
    $extras = isset($_POST['extras']) ? implode(", ", $_POST['extras']) : "Ninguno";

    $sql_update = "UPDATE pedidos SET cliente='$cliente', bebida='$bebida', tamano='$tamano', extras='$extras', sucursal='$sucursal' WHERE id=$id";
    if (mysqli_query($conexion, $sql_update)) {
        echo "<script>alert('¡Pedido actualizado correctamente!'); window.location='index.php';</script>";
    }
}

// 4. BÚSQUEDA (SELECT)
$filtro = "";
if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $busqueda = $_GET['buscar'];
    $filtro = "WHERE cliente LIKE '%$busqueda%' OR bebida LIKE '%$busqueda%'";
    $mensaje_estado = "Mostrando resultados de búsqueda para: '$busqueda'";
}
$resultado_pedidos = mysqli_query($conexion, "SELECT * FROM pedidos $filtro ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Starbucks Coffee - Gestión de Pedidos</title>
    <link rel="stylesheet" href="estilos.css">
    <!-- Enlace a iconos (Imágenes icónicas) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- DISEÑO DE MENÚS -->
    <nav class="menu-principal">
        <div class="logo">
            <img src="https://upload.wikimedia.org/wikipedia/en/thumb/d/d3/Starbucks_Corporation_Logo_2011.svg/1200px-Starbucks_Corporation_Logo_2011.svg.png" alt="Logo Starbucks" width="45">
            <span>STARBUCKS COFFEE</span>
        </div>
        <ul>
            <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="#formulario-pedido"><i class="fas fa-coffee"></i> Nuevo Pedido</a></li>
            <li><a href="#tabla-pedidos"><i class="fas fa-list"></i> Consultar Pedidos</a></li>
            <li><a href="#" onclick="mostrarInfo()"><i class="fas fa-info-circle"></i> Acerca de</a></li>
        </ul>
    </nav>

    <!-- BARRA DE HERRAMIENTAS -->
    <div class="barra-herramientas">
        <button type="button" onclick="window.location='index.php'"><i class="fas fa-file"></i> Nuevo / Limpiar</button>
        <button type="button" onclick="window.print()"><i class="fas fa-print"></i> Imprimir Ticket</button>
        
        <!-- Formulario de Búsqueda (SELECT) -->
        <form method="GET" action="index.php" class="form-busqueda">
            <input type="text" name="buscar" placeholder="Buscar cliente o bebida...">
            <button type="submit"><i class="fas fa-search"></i> Buscar</button>
        </form>
    </div>

    <div class="contenedor">
        <!-- SECCIÓN IZQUIERDA: FORMULARIO CON TODOS LOS COMPONENTES -->
        <section id="formulario-pedido" class="tarjeta">
            <h2><i class="fas fa-mug-hot"></i> <?php echo $edit_id ? "Modificar Pedido #$edit_id" : "Registrar Pedido"; ?></h2>
            
            <form method="POST" action="index.php" onsubmit="return validarFormulario()">
                <input type="hidden" name="id_pedido" value="<?php echo $edit_id; ?>">

                <!-- Etiqueta + Caja de texto -->
                <label for="cliente">Nombre del Cliente:</label>
                <input type="text" id="cliente" name="cliente" value="<?php echo $edit_cliente; ?>" placeholder="Ej. Ana López" required>

                <!-- Lista desplegable (Select) -->
                <label for="bebida">Selecciona tu Bebida:</label>
                <select id="bebida" name="bebida" required>
                    <option value="">-- Elige una bebida --</option>
                    <option value="Caramel Macchiato" <?php if($edit_bebida=="Caramel Macchiato") echo "selected"; ?>>Caramel Macchiato</option>
                    <option value="Frappuccino Mocha" <?php if($edit_bebida=="Frappuccino Mocha") echo "selected"; ?>>Frappuccino Mocha</option>
                    <option value="Caffè Americano" <?php if($edit_bebida=="Caffè Americano") echo "selected"; ?>>Caffè Americano</option>
                    <option value="Matcha Green Tea Latte" <?php if($edit_bebida=="Matcha Green Tea Latte") echo "selected"; ?>>Matcha Green Tea Latte</option>
                </select>

                <!-- Botones de opción (Radio buttons) -->
                <label>Tamaño del Vaso:</label>
                <div class="grupo-opciones">
                    <input type="radio" id="alto" name="tamano" value="Alto" <?php if($edit_tamano=="Alto") echo "checked"; ?>>
                    <label for="alto" class="inline">Alto (354 ml)</label>

                    <input type="radio" id="grande" name="tamano" value="Grande" <?php if($edit_tamano=="Grande") echo "checked"; ?>>
                    <label for="grande" class="inline">Grande (473 ml)</label>

                    <input type="radio" id="venti" name="tamano" value="Venti" <?php if($edit_tamano=="Venti") echo "checked"; ?>>
                    <label for="venti" class="inline">Venti (591 ml)</label>
                </div>

                <!-- Casillas de verificación (Checkboxes) -->
                <label>Extras y Personalización:</label>
                <div class="grupo-opciones">
                    <input type="checkbox" id="deslactosada" name="extras[]" value="Leche Deslactosada">
                    <label for="deslactosada" class="inline">Leche Deslactosada</label><br>

                    <input type="checkbox" id="crema" name="extras[]" value="Crema Batida">
                    <label for="crema" class="inline">Crema Batida</label><br>

                    <input type="checkbox" id="shot" name="extras[]" value="Shot Extra Espresso">
                    <label for="shot" class="inline">Shot Extra de Espresso</label>
                </div>

                <!-- Lista simple (Listbox con atributo size) -->
                <label for="sucursal">Sucursal de Entrega (Lista Simple):</label>
                <select id="sucursal" name="sucursal" size="3" required>
                    <option value="Sucursal Centro" <?php if($edit_sucursal=="Sucursal Centro") echo "selected"; ?>>Sucursal Centro</option>
                    <option value="Sucursal Plaza Mayor" <?php if($edit_sucursal=="Sucursal Plaza Mayor") echo "selected"; ?>>Sucursal Plaza Mayor</option>
                    <option value="Sucursal Avenida Norte" <?php if($edit_sucursal=="Sucursal Avenida Norte") echo "selected"; ?>>Sucursal Avenida Norte</option>
                </select>

                <!-- Botones de acción -->
                <div class="botones-form">
                    <?php if ($edit_id): ?>
                        <button type="submit" name="btn_actualizar" class="btn-verde"><i class="fas fa-sync"></i> Actualizar Pedido</button>
                        <a href="index.php" class="btn-cancelar">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="btn_guardar" class="btn-verde"><i class="fas fa-save"></i> Guardar Pedido</button>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <!-- SECCIÓN DERECHA: TABLA DE RESULTADOS -->
        <section id="tabla-pedidos" class="tarjeta">
            <h2><i class="fas fa-receipt"></i> Pedidos Registrados</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Bebida</th>
                        <th>Tamaño</th>
                        <th>Extras</th>
                        <th>Sucursal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($fila = mysqli_fetch_assoc($resultado_pedidos)): ?>
                    <tr>
                        <td><?php echo $fila['id']; ?></td>
                        <td><?php echo $fila['cliente']; ?></td>
                        <td><?php echo $fila['bebida']; ?></td>
                        <td><?php echo $fila['tamano']; ?></td>
                        <td><?php echo $fila['extras']; ?></td>
                        <td><?php echo $fila['sucursal']; ?></td>
                        <td class="acciones">
                            <!-- Enlace para Modificar (UPDATE) -->
                            <a href="index.php?editar=<?php echo $fila['id']; ?>" class="btn-editar" title="Editar"><i class="fas fa-edit"></i></a>
                            <!-- Enlace para Eliminar con caja de diálogo (DELETE) -->
                            <a href="index.php?eliminar=<?php echo $fila['id']; ?>" class="btn-eliminar" onclick="return confirmarEliminacion()" title="Eliminar"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </div>

    <!-- BARRA DE ESTADO -->
    <footer class="barra-estado">
        <span><i class="fas fa-database"></i> Base de Datos: Conectada</span>
        <span><?php echo $mensaje_estado; ?></span>
        <span id="reloj"></span>
    </footer>

    <script src="script.js"></script>
</body>
</html>