<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal</title>
    <?php
    include_once('pluginsHead.php')
    ?>
    </head>
<body id="body-pd">
    <?php
    include_once ('nav.php')
    ?>
    <!--Container Main start-->
    <div class="height-100">
        <h4>COMPONENTES PRINCIPALES</h4>

        <!-- Grafico de pastel -->
        <figure class="highcharts-figure">
            <div id="container"></div>
            <p class="highcharts-description">
                Pie charts are very popular for showing a compact overview of a
                composition or comparison. While they can be harder to read than
                column charts, they remain a popular choice for small datasets.
            </p>
        </figure>
    </div>
    <!--Container Main end-->
    <script type='text/javascript' src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js'></script>
    <script type='text/javascript'></script>
                            
</body>
</html>

<script src="assets/js/graficas.js"></script>