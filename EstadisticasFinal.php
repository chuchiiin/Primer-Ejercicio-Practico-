<?php
    // EstadisticasFinal.php

    // Recibir todas las calificaciones
    $calif_r= [];
    //Alumnos con np
    $A_np = [];

    // Procesar cada alumno
    $alumnos = ["Fulano", "Mengano", "Sutano", "Maximiliano", "Brayan", 
               "Gabriel", "Cynthia", "Brittany", "Kevin", "Steve"];

    foreach ($alumnos as $alumno) {
        $campo = "cbo_" . $alumno; //ejemplo... campo = cbo_Fulano
        $calif_con_Alum = $_REQUEST[$campo]; //... calif_con_Alum = cbo_Fulano --> 8 (suponiendo que saco eso)
                                             //...REQUEST, trae la infomacion del formulario (CalificacionesMejorado), tomando como refrencia el nombre del alumno, para obtener su calificacion, por esa razon usamos este ejemplo: "Fulano-->8"
        if ($calif_con_Alum === "NP") {
            $A_np[] = $alumno;
        } else {
            $calif_r[$alumno] = (int)$calif_con_Alum;
        }
    }


    // 1. APROVECHAMIENTO GENERAL (Promedio)

    $sum_calif = array_sum($calif_r); //array_sum --> suma los valores que hay en el arreglo
    $total_Acalif = count($calif_r); //$calif_r--> signfica las calificaciones recibidas
    $aprov_general = 0;

    if ($total_Acalif > 0) {
        $aprov_general = $sum_calif / $total_Acalif;
    }


    // 2. % DE APROBADOS Y REPROBADOS
    $apr = 0;
    $rep = 0;

    foreach ($calif_r as $calif_con_Alum) {
        if ($calif_con_Alum >= 6) {
            $apr++;
        } else {
            $rep++;
        }
    }

    $porc_apr = 0;
    $porc_rep = 0;

    if ($total_Acalif > 0) {
        $porc_apr = ($apr / $total_Acalif) * 100;
        $porc_rep = ($rep / $total_Acalif) * 100;
    }


    //3. PEOR Y MEJOR CALIF
    $mejor_c = 0;
    $peor_c = 0;
        if($total_Acalif > 0){
            $mejor_c=max($calif_r);
            $peor_c=min($calif_r);
        }else{
            $mejor_c=0;
            $peor_c=0;
        }

    
    //4. ALUMNOS EN AREA DE OPORTUNIDAD (Reprobados)
        $alum_A_opor = [];
        foreach($calif_r as $alumno => $calif_con_Alum){ //ejemplo: Fulano => Fulano-->8
                if($calif_con_Alum < 6){
                    $alum_A_opor[] = $alumno; 
                }
        }

?>


<!DOCTYPE html>
<html>
    <head>
        <title>Estadisticas de alumnos</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Estadísticas de Calificaciones</h1>

        <!-- 1. Aprovechamiento General -->
        <h2>Aprovechamiento General</h2>
        <p>Promedio del grupo: <strong><?php echo number_format($aprov_general, 2); ?></strong></p>
    
        <!-- 2. Porcentajes de aprobados y reprobados -->
        <h2>Porcentajes de aprobados y reprobados</h2>
        <p>Aprobados: <strong><?php echo number_format($porc_apr,2); ?>%</strong>(<?php echo $apr;?> alumnos)</p>
        <p>Reprobados: <strong><?php echo number_format($porc_rep,2); ?>%</strong>(<?php echo $rep;?> alumnos)</p>

        <!-- 3. Peor y Mejor Calificación -->
        <h2>Calificaciones (Mejor y peor)</h2>
        <p>Mejor calificación: <strong><?php echo $mejor_c; ?></strong></p>
        <p>Peor calificación: <strong><?php echo $peor_c; ?></strong></p>
    
         <!-- 4. Alumnos en Área de Oportunidad -->
        <h2>Alumnos en Área de Oportunidad</h2>
        <?php if (count($alum_A_opor) > 0): ?>
        <ul>
            <?php foreach ($alum_A_opor as $alumno): ?>
                <li><?php echo $alumno; ?></li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <p>No hay alumnos en área de oportunidad</p>
        <?php endif; ?>

        <!-- 5. Alumnos con NP -->
        <h2>Alumnos con NP (No Presentado)</h2>
        <?php if (count($A_np) > 0): ?>
            <ul>
                <?php foreach ($A_np as $alumno): ?>
                    <li><?php echo $alumno; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
           <p>Todos los alumnos tienen calificación</p>
        <?php endif; ?>
        <a href="CalificacionesFinal.php">Regresar al formulario</a>
    </body>
</html>

