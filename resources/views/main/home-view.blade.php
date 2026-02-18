@extends('templates.MainTemplate')
@section('body')
    @include('inicio.estadisticas')
@endsection



@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
    <script>
        $(document).ready(function() {
            // --- CÓDIGO NUEVO PARA EL QR ---
            // 1. Detectamos si la URL tiene parametros
            const urlParams = new URLSearchParams(window.location.search);
            
            // 2. Si existe el parametro "abrir" con valor "denuncia"
            if (urlParams.get('abrir') === 'denuncia') {
                console.log("QR Detectado: Abriendo formulario...");
                // 3. Simulamos el clic cargando la vista del formulario
                LoadPage('{{ route("Proyecto.Form") }}');
            }
            // -------------------------------

            // ... AQUÍ SIGUE TU CÓDIGO ORIGINAL DE LAS GRÁFICAS ...
            var cData = JSON.parse('<?php echo $data; ?>')
            
            const ctx = document.getElementById('chartDepar');
            const myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: cData.depNombre,
                    datasets: [{
                        label: 'Denuncias por departamento',
                        data: cData.depTotal,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(255, 159, 64, 0.2)',
                            'rgba(255, 205, 86, 0.2)',
                            'rgba(75, 192, 192, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(153, 102, 255, 0.2)',
                            'rgba(201, 203, 207, 0.2)'
                        ],
                        borderColor: [
                            'rgb(255, 99, 132)',
                            'rgb(255, 159, 64)',
                            'rgb(255, 205, 86)',
                            'rgb(75, 192, 192)',
                            'rgb(54, 162, 235)',
                            'rgb(153, 102, 255)',
                            'rgb(201, 203, 207)'
                        ],
                        borderWidth: 1
                    }],
                },
                options: {
                    scales: {
                        yAxes: [{
                            ticks: { beginAtZero: true }
                        }]
                    },
                    indexAxis: 'y'
                }
            })

            const ctx2 = document.getElementById('chartCat');
            const myChart2 = new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: cData.catNombre,
                    datasets: [{
                        label: 'Denuncias por categoría',
                        data: cData.catTotal,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(255, 159, 64, 0.2)',
                            'rgba(255, 205, 86, 0.2)',
                            'rgba(75, 192, 192, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(153, 102, 255, 0.2)',
                            'rgba(201, 203, 207, 0.2)'
                        ],
                        borderColor: [
                            'rgb(255, 99, 132)',
                            'rgb(255, 159, 64)',
                            'rgb(255, 205, 86)',
                            'rgb(75, 192, 192)',
                            'rgb(54, 162, 235)',
                            'rgb(153, 102, 255)',
                            'rgb(201, 203, 207)'
                        ],
                        borderWidth: 1,
                    }],
                },
                options: {
                    scales: {
                        yAxes: [{
                            ticks: { beginAtZero: true }
                        }]
                    }
                }
            })
        })
    </script>
@endsection


