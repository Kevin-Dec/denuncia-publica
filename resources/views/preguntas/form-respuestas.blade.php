<script type="text/javascript" src="{{ asset('js/jquery.mask.js') }}"></script>

@foreach ($Preguntas as $Pregunta)
    @php
        
        $Dependiente = '';
        $ErrorMessage = '';
        $Dependiente = '';
        $ErrorMessage = '';
        $DivDepende = '';
        if ($Pregunta->DEPENDE > 0) {
            $DivDepende = '<div class="col-12 ml-10" id="contenedor' . $Pregunta->preg_id . '"></div>';
            $Dependiente = 'dependiente';
        }
    @endphp

    <div class="col-sm-12 col-xl-6 col-md-6 m-0 row mt-3 form-outer">
        <div class="col-12 m-0 p-0 d-flex justify-content-between align-items-center" id="hija">
            <span class="text-black black small mt-1 jutify-content-end">{{ $Pregunta->preg_nombre }}</span>
            {{-- <div type="button" class="btn bg-info p-2 rounded-0 text-center justify-content-end" data-bs-toggle="tooltip"
                data-bs-placement="top" title="{{ $Pregunta->PREG_AYUDA }}">
                <i class="fas fa-question black"></i>
            </div> --}}
        </div>

        @switch($Pregunta->tipe_id)
            @case(2)
                @php
                    $ErrorMessage = 'Seleccione una opción';
                    //$selecciones[] = $Pregunta->preg_id;
                    $idPregunta;
                    if (isset($Pregunta->preg_id)) {
                        $idPregunta = $Pregunta->preg_id;
                    } else {
                        $idPregunta = $Pregunta->preg_id;
                    }
                    $options = DB::select('SELECT opciones.opci_id, opciones.opci_nombre FROM opciones, pregunta_opcion WHERE pregunta_opcion.opci_id = opciones.opci_id AND preg_id = ?', [$idPregunta]);
                @endphp
                <select class="form-control {{ $Dependiente }}" id='campoPregunta{{ $idPregunta }}'
                    name='campoPregunta[{{ $idPregunta }}]' required>
                    <option value="0" selected disabled>Seleccionar</option>
                    @foreach ($options as $option)
                        <option value="{{ $option->opci_id }}">{{ $option->opci_nombre }}</option>
                    @endforeach

                </select>
            @break
            @case(3)
                @php $ErrorMessage = 'Complete este campo'; @endphp
                <input type='text' class='form-control {{ $Dependiente }}{{ $Pregunta->vali_clase }}'
                    id='campoPregunta{{ $Pregunta->preg_id }}' required name='campoPregunta[{{ $Pregunta->preg_id }}]'
                    min='0' max='10000000' value="">
                    @php
                    echo' <script>
                         validacion();
                     </script>';
                 @endphp
            @break
            @case(4)
                @php $ErrorMessage = 'Ingrese un valor'; @endphp
                <input type='number' class='form-control {{ $Dependiente }} {{ $Pregunta->vali_clase }}' required
                    id='campoPregunta{{ $Pregunta->preg_id }}' name='campoPregunta[{{ $Pregunta->preg_id }}]' min='0'
                    max='10000000' step='1' value="">
            @break
            @case(5)
                @php $ErrorMessage = 'Ingrese un valor'; @endphp
                <input type='number' class='form-control {{ $Dependiente }} {{ $Pregunta->vali_clase }}' required
                    id='campoPregunta{{ $Pregunta->preg_id }}' name='campoPregunta[{{ $Pregunta->preg_id }}]' min='0'
                    max='10000000' step=".01" value="">
            @break
            @case(6)
                @php $ErrorMessage = 'Seleccione una fecha valida'; @endphp
                <input type="date" class='form-control {{ $Dependiente }}' required
                    id='campoPregunta{{ $Pregunta->preg_id }}' onkeydown="return false" max="{{ date('Y-m-d') }}"
                    name='campoPregunta[{{ $Pregunta->preg_id }}]' value="">
            @break
            @case(7)
                @php $ErrorMessage = 'Adjunte un archivo'; @endphp
                <div class="custom-file p-0 mb-3">
                    <input type="file" class="form-control" id='campoPreguntaAdjunto{{ $Pregunta->preg_id }}'
                        multiple="multiple" name='campoPreguntaAdjunto[{{ $Pregunta->preg_id }}][]' accept="*"
                        value="">
                </div>
            @break
            @case(8)
                @php $ErrorMessage = 'Ingrese un valor'; @endphp
                <textarea class="form-control" id='campoPregunta{{ $Pregunta->preg_id }}'   
                    name='campoPregunta[{{ $Pregunta->preg_id }}]'></textarea>
            @break
            @case(9)
                @php $ErrorMessage = 'Adjunte un archivo'; @endphp
                <div class="custom-file p-0 mb-3">
                    <input type="file" class="form-control" id='campoPreguntaAdjunto{{ $Pregunta->preg_id }}' required
                        name='campoPreguntaAdjunto[{{ $Pregunta->preg_id }}]'
                        onchange="readURL(this, '#LabelP{{ $Pregunta->preg_id }}', '#campoPreguntaAdjunto{{ $Pregunta->preg_id }}')"
                        accept="application/pdf" value="">
                </div>
            @break
            @case(10)
                @php
                    $ErrorMessage = 'Seleccione una opción';
                    //array_push($selecciones, $Pregunta->preg_id);
                @endphp
                <select multiple class="selectpicker form-control {{ $Dependiente }}"
                    id='campoPregunta{{ $Pregunta->preg_id }}' name='campoPregunta[{{ $Pregunta->preg_id }}]'>
                    <option disabled value="">Seleccionar</option>
                </select>
            @break
            @case(11)
                <div class="input-group p-0">
                    <input type="text" class="form-control" id='campoPregunta{{ $Pregunta->preg_id }}'
                        name='campoPregunta[{{ $Pregunta->preg_id }}]' required readonly>
                    <div class="input-group-text p-0">
                        <button type="button" class="btn btn-sm colorSea text-white w-100 h-100"
                            onclick="MostrarMapa({{ $Pregunta->preg_id }})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                                <path
                                    d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z" />
                            </svg>
                        </button>
                    </div>
                </div>
            @break
            @case(12)
                @php $ErrorMessage = 'Complete este campo'; @endphp
                <input type='email' class='form-control {{ $Dependiente }}{{ $Pregunta->vali_clase }}'
                    pattern="^[a-z0-9!#$%&'*+/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'*+/=?^_`{|}~-]+)*@(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$"
                    id='campoPregunta{{ $Pregunta->preg_id }}' required placeholder='correo@dominio.com'
                    name='campoPregunta[{{ $Pregunta->preg_id }}]'"
                    min='0' max='10000000' value="  ">
                
             @break
             @case(13)
             <div class="input-group p-0">
                 <input type="text" class="form-control" id='campoPregunta{{ $Pregunta->preg_id }}'
                     name='campoPregunta[{{ $Pregunta->preg_id }}]' required readonly>
                 
             </div>
         @break
         @case(14)
         <div class="input-group p-0">
             <input type="text" class="form-control" id='campoPregunta{{ $Pregunta->preg_id }}'
                 name='campoPregunta[{{ $Pregunta->preg_id }}]' required readonly>
             
         </div>
     @break
                @default
                @break
            @endswitch

        <div class="invalid-feedback small">
            {{ $ErrorMessage }}
        </div>


    </div>

    {!! $DivDepende !!}
@endforeach
<div id="map" class="my-4 d-none" idMapa="" variable="#coordenadas"></div>
                </div>