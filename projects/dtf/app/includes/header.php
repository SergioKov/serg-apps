
<?php

if($_SERVER['HTTP_HOST'] === 'serg-apps.com'){//HOSTALIA
        $dtf_app_logo_sm = 'dtf_app_logo_sm.png';
    }else{//LOCALHOST
        $dtf_app_logo_sm = 'dtf_app_logo_sm_local.png';//con texto LOCAL para distinguirlo visualmente
    }
?>    
    <!-- header -->
    <header>

        <!-- Menu de Header arriba - contenedor de transponer arriba ... -->
        <div id="menu_contenido" class="">
            <div id="menu_contenido_inner">

                <div id="head_block_l" onclick="hideShowPuntosMenu()">
                    <div id="hamburger" class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>

                <div id="head_block_c">
                    <div id="head_block_almacen_uso" class="btn d-none" onclick="showBlockName('almacenes')">...</div>
                    <a href="<?= RUTA_APP ?>home">
                        <img class="logo_sm" src="<?= RUTA_APP ?>images/<?= $dtf_app_logo_sm ?>" alt="Logo de DTF App">
                    </a>
                </div>

                <div id="head_block_r">
                    <div class="wr_login" onclick="manejarLogin();" data-block_name="login" title="Login">
                        <img id="img_login" class="btn_img" src="<?= RUTA_APP ?>./app/images/login2_yellow.svg">
                    </div>
                </div>

            </div>
        </div><!--/#menu_contenido-->

        <!-- Puntos Menu - contenedor de menu desplegable... -->
        <div id="puntosMenu" class="">
            <ul>
                <li onclick="showBlockName(this.dataset.block_name)" data-block_name="almacenes">Almacenes</li>
                <li onclick="showBlockName(this.dataset.block_name)" data-block_name="clientes">Clientes</li>

                <li class="d-none" onclick="showBlockName(this.dataset.block_name)" data-block_name="productos">Productos</li>
                <li class="d-none" onclick="showBlockName(this.dataset.block_name)" data-block_name="bonos">Bonos</li>
                <li class="d-none" onclick="showBlockName(this.dataset.block_name)" data-block_name="servicios">Servicios</li>
                <li class="d-none" onclick="showBlockName(this.dataset.block_name)" data-block_name="tarifas">Tarifas</li>
                <li class="d-none" onclick="showBlockName(this.dataset.block_name)" data-block_name="conceptos">Conceptos</li>

                <li onclick="showBlockName(this.dataset.block_name)" data-block_name="taquillas">Taquillas</li>
                <li onclick="showBlockName(this.dataset.block_name)" data-block_name="pedidos">Pedidos</li>
                <li onclick="showBlockName(this.dataset.block_name)" data-block_name="movimientos">Movimientos</li>

                <li onclick="showBlockName(this.dataset.block_name)" data-block_name="pestanias">Otras Pestañas</li>


                <li class="d-none" on-click="" data-block_name="usuarios">Usuarios</li>
                <li>---</li>
                <li><a href="/home">Serg-Apps.com</a></li>
            </ul>
        </div><!--/#puntosMenu-->

    </header>
    <!-- /header -->


