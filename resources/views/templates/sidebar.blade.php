<div id="layoutSidenav_nav">
    <nav class="sidenav shadow-right sidenav-dark">
        <div class="sidenav-menu ">
            <div class="nav accordion" id="accordionSidenav">
                <div class="mt-3">
                    <img class="img-fluid "
                        src="{{$Info->sucu_logo}}" alt="" draggable="false">
                </div>

                <!-- Sidenav Menu Heading (Core)-->
                <div class="sidenav-menu-heading">MENU PRINCIPAL</div>

                <a class="nav-link collapsed active" href="javascript:void(0);" data-bs-toggle="collapse"
                    data-bs-target="#collapseDashboards" aria-expanded="false"
                    aria-controls="collapseDashboards">
                    <div class="nav-link-icon "><i data-feather="activity"></i></div>
                    <span class=""> Panel de usuario</span>

                    <div class="sidenav-collapse-arrow text-light"><i class="fas fa-angle-down"></i></div>
                </a>

                <div class="collapse show" id="collapseDashboards" data-bs-parent="#accordionSidenav">
                    <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
                        <a class="nav-link " href="{{route('home-home')}}">¿Qué es una denuncia ambiental?</a>
                        <a class="nav-link " href="#" >Información y estadisticas</a>
                        <a class="nav-link " href="#" onclick="LoadPage('{{route('permisos.index')}}')" >Estado de denuncias</a>
                        <a class="nav-link " href="#" onclick="LoadPage('{{route('Proyecto.Form')}}')">Ingresa tu denuncia</a>
                       <!-- <a class="nav-link " href="#" onclick="LoadPage('{{route('Home.LPage',[0])}}')">Seguimiento de Permiso</a> -->
                    </nav>
                </div>


            </div>
        </div>
    </nav>
</div>
