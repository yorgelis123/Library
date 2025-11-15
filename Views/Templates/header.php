<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url;?>Assets/css/main.css">
    <link href="<?php echo base_url; ?>Assets/css/datatables.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link href="<?php echo base_url; ?>Assets/css/select2.min.css" rel="stylesheet"/>
    <link href="<?php echo base_url; ?>Assets/css/estilos.css" rel="stylesheet"/>
    <link rel="stylesheet" type="text/css"
        href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url; ?>Assets/js/dataTables.min.js">
    <title>Library</title>
</head>

<body class="app sidebar-mini rtl">
    <!-- Navbar-->
    <header class="app-header"><a class="app-header__logo" href="">Biblioteca</a>
        <!-- Sidebar toggle button--><a class="app-sidebar__toggle" href="#" data-toggle="sidebar"
            aria-label="Hide Sidebar"></a>
        <ul class="app-nav">
            <!-- User Menu-->
            <li class="dropdown"><a class="app-nav__item" href="#" data-toggle="dropdown"
                    aria-label="Open Profile Menu"><i class="fa fa-user fa-lg"></i></a>
                <ul class="dropdown-menu settings-menu dropdown-menu-right">
                    <li><a class="dropdown-item" href="<?php echo base_url; ?>Users/salir"><i class="fa fa-sign-out fa-lg"></i> Salir</a></li>
                </ul>
            </li>
        </ul>
    </header>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <aside class="app-sidebar">
        <div class="app-sidebar__user">
            <div>
                <p class="app-sidebar__user-name"></p>
                <p class="app-sidebar__user-designation">LYBRARY</p>
            </div>
        </div>
        <ul class="app-menu">
            <li><a class="app-menu__item active" href="<?php echo base_url; ?>Administracion/home"><i class="app-menu__icon fa fa-dashboard"></i><span
                        class="app-menu__label">Dashboard</span></a></li>
            <li class="treeview"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-wrench"></i><span class="app-menu__label">Administración</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                <ul class="treeview-menu">
                    <li><a class="treeview-item" href="<?php echo base_url; ?>Users"><i class="icon fa fa-user-o"></i> Usuarios</a></li>
                </ul>
            </li>
            <li><a class="app-menu__item" href="<?php echo base_url; ?>Authors"><i class="app-menu__icon fa fas fa-list-ol"></i><span class="app-menu__label">Autores</span></a></li>
            <li><a class="app-menu__item" href="<?php echo base_url; ?>Books"><i class="app-menu__icon fa fas fa-list-ol"></i><span class="app-menu__label">Libros</span></a></li>
            <li><a class="app-menu__item" href="<?php echo base_url; ?>Loans"><i class="app-menu__icon fa fas fa-list-ol"></i><span class="app-menu__label">Prestamos</span></a></li>
        </ul>
    </aside>
    <main class="app-content">
        <div class="app-title">