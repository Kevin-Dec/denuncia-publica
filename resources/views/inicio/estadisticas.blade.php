<div class="row">
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-start-lg border-start-primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="small fw-bold text-primary mb-1">Denuncias aceptadas</div>
                        <div class="h5">
                            {{ $denuncias[0]->total }}
                        </div>
                    </div>
                    <div class="ms-2"><i class="fas fa-chart-bar fa-2x text-gray-200"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-start-lg border-start-secondary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="small fw-bold text-secondary mb-1">Denuncias finalizadas</div>
                        <div class="h5">{{ $denuncias[1]->total }}</div>
                    </div>
                    <div class="ms-2"><i class="fas fa-chart-bar fa-2x text-gray-200"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 mb-2">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header">Denuncias por departamento</div>
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="chart-bar"><canvas id="chartDepar" width="100%" height="40"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header">Denuncias por categoría</div>
                        <div class="card-body">
                            <div class="chart-pie mb-2"><canvas id="chartCat" width="100%" height="80"></canvas></div>
                            <div class="list-group list-group-flush">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
        
    
