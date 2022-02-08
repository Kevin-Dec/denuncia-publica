@foreach ($data as $item)
    <option value="{{$item->clave}}">{{$item->valor}}</option>
@endforeach