
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>MEDICAL CLINIC</title>

    <link rel="stylesheet" href="estilo.css">

</head>
<body>

    <header class="main-header">
        <div class="logo">MEDICAL CLINIC </div>
        <nav>
            <a href="#medico-form">Registro Médico</a>
            <a href="#paciente-form">Registro Paciente</a>
            <a href="#base-datos">Base de Datos</a>
        </nav>
    </header>

    <section class="forms-container">

        <form id="" class="form-card doctor-form" action="insertdoctor.php" method="post">
            <fieldset>
                <legend>Registro de Personal Médico</legend>
                <label for="nombre_doc">Nombre:</label>
                <input type="text" id="" name="nombre" required><br><br>

                <label for="cedula_doc">Cédula (ID):</label>
                <input type="text" name="cedula" id="" required><br><br>
                
                <label for="contacto_doc">Contacto:</label>
                <input type="text" name="contacto" id="" required><br><br>
                
                <label for="especialidad">Especialidad:</label>
                <input type="text" name="especialidad" id="" required><br><br>
                
                <input type="submit" value="Registrar Médico" class="btn-doctor">
            </fieldset>
        </form>

        <form id="" class="form-card patient-form" action="insertpax.php" method="post">
            <fieldset>
                <legend>Registro de Paciente</legend>
                <label for="nombre_pax">Nombre:</label>
                <input type="text" id="" name="nombre" required><br><br>

                <label for="cedula_pax">Cédula (ID):</label>
                <input type="text" name="cedula" id="" required><br><br>
                
                <label for="contacto_pax">Contacto:</label>
                <input type="text" name="contacto" id="" required><br><br>
                
                <input type="submit" value="Registrar Paciente" class="btn-patient">
            </fieldset>
        </form>

        <form class="form-card patient-form" action="insertenferm.php" method="post">
            <fieldset>
                <legend>Registro de Enfermedad</legend>
                <label for="nombre">Nombre de Enfermedad</label>
                <input type="text" id="" name="nombre" required><br><br>
                
                <input type="submit" value="Registrar" class="btn-enferm">
            </fieldset>
        </form>

        
        
    </section>
    
    <section class="forms-container2">
        <form class="form-card patient-form" action="inserthistorial.php" method="post">
            <fieldset>
                <legend>Registro de Consulta</legend>
                <label for="consulta">Consulta:</label>
                <input type="text" id="" name="consulta" class="input-consult" required><br><br>

            <div class="select-group">
                <label for="doctor">Nombre del paciente:</label>    
                <select name="id_paciente" id="id_paciente" required>
                    <option value="">Seleccione nombre del paciente</option>
                        <?php
                        include 'conexion.php';
                        $sql = "SELECT id, nombre FROM pacientes";
                        $result = $conexion->query($sql);
                        while ($row = $result->fetch_assoc()) {
                            echo
                            "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
                        }
                        ?>
                </select><br><br>

                <label for="doctor">Nombre del doctor:</label>
                <select name="id_doctor" id="id_doctor" required>
                    <option value="">Seleccione nombre del doctor</option>
                        <?php
                        include 'conexion.php';
                        $sql = "SELECT id, nombre FROM doctores";
                        $result = $conexion->query($sql);
                        while ($row = $result->fetch_assoc()) {
                            echo
                            "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
                        }
                        ?>
                </select><br><br>

                <label for="enfermedad">Nombre de la enfermedad:</label>
                <select name="id_enfermedad" id="id_enfermedad" required>
                    <option value="">Seleccione enfermedad</option>
                        <?php
                        include 'conexion.php';
                        $sql = "SELECT id, nombre FROM enfermedades";
                        $result = $conexion->query($sql);
                        while ($row = $result->fetch_assoc()) {
                            echo
                            "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
                        }
                        ?>
                </select><br><br>
            </div>
                    
                <input type="submit" value="Registrar" class="btn-consult">
            </fieldset>
        </form>
    </section>

    <section id="" class="data-section">
        <h2>Base de Datos de Registros</h2>

        <div class="controls-bar">
            <input type="text" placeholder="Buscar por Nombre...">
            <button class="btn-search">Buscar</button>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tipo</th> <th>Nombre</th>
                        <th>ID/Cédula</th>
                        <th>Contacto</th>
                        <th>Especialidad</th>
                        <th>Acciones</th> </tr>
                </thead>
                <tbody>
                        <?php
                        // Asumo que 'conexion.php' incluye la conexión $conexion
                        include 'conexion.php'; 
                        
                        // Tu consulta UNION ALL que incluye el campo 'tipo'
                        $sql = "SELECT 'doctor' AS tipo, nombre, cedula, contacto, especialidad FROM doctores 
                                UNION ALL 
                                SELECT 'paciente' AS tipo, nombre, cedula, contacto, 'N/A' AS especialidad FROM pacientes";
                        $result = $conexion->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                
                                // **Línea clave que usa el Operador Ternario**
                                // Asigna la clase CSS a la fila: 'doctor' o 'paciente'
                                $clase_css = $row['tipo'];
                                
                                // Asigna el texto a mostrar: 'Médico' o 'Paciente'
                                $tipo_display = ($row['tipo'] == 'doctor') ? '👨‍⚕️ Médico' : '🧍 Paciente';
                                
                                echo "<tr class='$clase_css'>
                                        <td>" . $tipo_display . "</td> 
                                        <td>" . $row['nombre'] . "</td>
                                        <td>" . $row['cedula'] . "</td>
                                        <td>" . $row['contacto'] . "</td>
                                        <td>" . $row['especialidad'] . "</td>
                                        <td><button class='action-btn view'>Ver</button> <button class='action-btn delete'>Eliminar</button></td>
                                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>No hay registros en la base de datos</td></tr>";
                        }
                        
                        // Cierra la conexión al final
                        if (isset($conexion) && $conexion->ping()) {
                            $conexion->close();
                        }
                        ?>
                </tbody>
            </table>
        </div>
    </section>

</body>
</html>
<!-- <tr>
    <td><span class="tag doctor">Médico</span></td>
    <td>Dr. Juan Pérez</td>
    <td>12345</td>
    <td>555-1234</td>
    <td>Cardiología</td>
    <td><button class="action-btn view">Ver</button> <button class="action-btn delete">Eliminar</button></td>
</tr> -->

<!-- <tr>
    <td>Ana Gómez</td>
    <td>P-9876</td>
    <td>555-5678</td>
    <td>N/A</td>
    <td><button class="action-btn view">Ver</button> <button class="action-btn delete">Eliminar</button></td>
</tr> -->