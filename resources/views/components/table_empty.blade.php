<div class="table-responsive col-12 m-0 p-0">
    <div class="me-2 d-flex{{isset($classBuscar) ? $classBuscar : ''}}">
        <div class="input-icon">
            <input type="text" id="{{isset($IdBuscar) ? $IdBuscar: "Buscador"}}" class="form-control" placeholder="Buscar..."
            {{isset($accionBuscar) ? $accionBuscar: ""}} >
       
        </div>
        <div class="input-icon m-2">
            <span class="input-icon-addon">
                <i class="fas fa-search"></i>
            </span>  

        </div>
       
    </div>
    <table class="table card-table table-vcenter text-nowrap " id="dataTable" width="100%" cellspacing="0">
        <thead class=" whiteSmoke">
            <tr class="small black">
                {{$header}}
            </tr>
        </thead>
        <tbody id="{{isset($IdTabla) ? $IdTabla : 'TablaEmpty'}}" >
            {{$body}}
        </tbody>
    </table>    
</div>    
