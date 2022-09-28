<div class="card mb-4">
    <div class="card-header">Lista de Denuncias</div>
    <div class="card-body">
        <x-table_empty>
            @slot('header')
                <th>Codigo de denuncia</th>
                <th>Descripcion</th>
                {{-- <th>Localidad</th> --}}
                <th>Estado de denuncia</th>
                <th>Fecha de aceptacion</th>
            @endslot
            @slot('accionBuscar')
                onkeyup="if(event.keyCode == 13) MakeRequestData('{{ route('buscar-denuncia') }}' + '/' + $(this).val() ,
        '#TablaEmpty', true)"
            @endslot

            @slot('body')
                @include('permiso.data')                
            @endslot
        </x-table_empty>
    </div>
</div>

