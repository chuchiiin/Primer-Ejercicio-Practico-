<?php
    $alumnos = ["Fulano","Mengano","Sutano","Maximiliano","Brayan",
    "Gabriel","Cynthia","Brittany","Kevin","Steve"];

    $calificaciones = ["1","2","3","4","5","6","7","8","9","10","NP"];

?>





<html>
    <head></head>
        <body>
             <h1>Mis alumnos</h1>
                <form method="POST" action="EstadisticasFinal.php">
                    <table border>
                        <tr>
                            <th>Nombre</th>
                            <th>Calificaciones</th>
                        </tr>
                        <?php foreach ($alumnos as $alumno):?>
                        <tr>
                            <td>
                                <label><?php echo $alumno?></label>
                            </td>
                            <td>
                                <select name="cbo_<?php echo $alumno?>">
                                    <?php foreach($calificaciones as $calif): ?>
                                    <option><?php echo $calif?></option>
                                    <?php endforeach?>
                                </select>
                            </td>
                            <?php endforeach ?>
                        </tr>

                    </table>
                    <input type="submit">
                </form>
        </body>
</html>