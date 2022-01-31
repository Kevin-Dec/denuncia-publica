<div class="card mb-4">
    <div class="card-header">Lista de Permisos</div>
    <div class="card-body">

        <x-table_empty>
            @slot('header')
                    <th>Nº</th>
                    <th>Nombre permiso</th>
                    <th>Fecha creacion</th>
                    <th>Estado</th>
                    <th>Aciones</th>
            @endslot

            @slot('body')
                @foreach ($Permisos as $item)
                    <tr>
                        <td> {{$item->perm_id}} </td>
                        <td> {{$item->form_nombre}} </td>
                        <td> {{$item->perm_fecha}} </td>
                        <td><div class="badge bg-primary text-white rounded-pill">En Proceso</div></td>
                        <td><button class="btn btn-datatable btn-icon btn-transparent-dark me-2"
                            onclick="LoadPage('{{route('Home.LPage',[0])}}')"><i class="fas fa-copy text-info"></i></button></td>
                    </tr>

                @endforeach


            @endslot
        </x-table_empty>
    </div>
</div>

