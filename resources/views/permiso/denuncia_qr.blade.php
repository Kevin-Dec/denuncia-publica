<!-- Extendemos de tu vista principal para heredar CSS, JS, Navbar y Sidebar -->
@extends('main.home-view') 

<!-- Inyectamos el contenido en la sección 'body' que definiste en tu layout -->
@section('body')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12 col-lg-10">
            
            <!-- Tarjeta de presentación -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="m-0"><i class="fas fa-clipboard-list"></i> Formulario de Denuncia</h4>
                </div>
                
                <div class="card-body">
                    <!-- AQUÍ SE INCLUYE EL FORMULARIO QUE YA TIENES HECHO -->
                    <!-- Esto cargará el archivo form_proyecto.blade.php -->
                    @include('permiso.form_proyecto')
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Scripts específicos para limpiar la vista si viene de un QR
    $(document).ready(function() {
        // Opcional: Si quieres ocultar el Sidebar para que se vea más limpio en celular
        // $("body").addClass("sidenav-toggled"); 
    });
</script>
@endsection