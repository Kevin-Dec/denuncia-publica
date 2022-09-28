@forelse ($Permisos as $item)
    <tr>
        <td> {{ $item->perm_codigo }} </td>
        <td> {{ $item->detalle }} </td>
        {{-- <td> {{ $item->localidad }} </td> --}}
        <td> {{ $item->estado }} </td>
        <td> {{ $item->fecha_aceptacion}} </td>
    </tr>

@empty
    <tr>
        <td colspan="6">
            <h4 class="text-muted text-center mt-3">No se encontraron registros</h4>
        </td>
    </tr>
@endforelse
@include('permiso.paginador', ['Datos' => $Permisos, 'cols'=>7])
