<?php
    $currentPage = basename($_SERVER['PHP_SELF']);
?>
<header class="header" id="header">
    <div class="header_toggle"> <i class='bx bx-menu' id="header-toggle"></i> </div>
    <div class="header_img"> <img src="https://i.imgur.com/hczKIze.jpg" alt=""> </div>
</header>
<div class="l-navbar" id="nav-bar">
    <nav class="nav">
        <div>
            <a href="home.php" class="nav_logo">
                <i class='bx bx-layer nav_logo-icon'></i>
                <span class="nav_logo-name">Recursos Humanos <br>Sistema</span>
            </a>
            <div class="nav_list">
                <a href="home.php" class="nav_link <?php echo ($currentPage == 'home.php') ? 'active' : ''; ?>">
                    <i class='bx bx-grid-alt nav_icon'></i>
                    <span class="nav_name">Inicio</span>
                </a>
                <a href="usuarios.php" class="nav_link <?php echo (
                    $currentPage == 'usuarios.php' ||
                    $currentPage == 'agregarUsuario.php' ||
                    $currentPage == 'editar-usuario.php'
                ) ? 'active' : ''; ?>">
                    <i class='bx bx-user nav_icon'></i>
                    <span class="nav_name">Usuarios</span>
                </a>
                <a href="personal.php" class="nav_link <?php echo (
                    $currentPage == 'personal.php' ||
                    $currentPage == 'agregarPersonal.php' ||
                    $currentPage == 'editar-personal.php'
                ) ? 'active' : ''; ?>">
                    <i class='bx bx-message-square-detail nav_icon'></i>
                    <span class="nav_name">Personal</span>
                </a>
            </div>
        </div>
        <a href="salir.php" class="nav_link">
            <i class='bx bx-log-out nav_icon'></i>
            <span class="nav_name">Cerrar Sesión</span>
        </a>
    </nav>
</div>