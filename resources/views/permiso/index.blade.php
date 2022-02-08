<div class="card mb-4">
    <div class="card-header">Lista de Permisos</div>
    <div class="card-body">

        <x-table_empty>
            @slot('header')
                    <th>Codigo de denuncia</th>
                    <th>Descripcion</th>
                    <th>Localidad</th>
                    <th>Fecha de incidente</th>
            @endslot

            @slot('body')
                @foreach ($Permisos as $item)
                    <tr>
                        <td> {{$item->perm_codigo}} </td>
                        <td> {{$item->perm_id}} </td>
                        <td> {{$fecha}} </td>
                        <td></td>
                    </tr>

                @endforeach


            @endslot
        </x-table_empty>
    </div>
</div>

