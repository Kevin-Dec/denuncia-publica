@foreach ($Preguntas as $Pregunta)
    @if (!isset($hijas))
        @if ($FormActual != $Pregunta->secc_id)

            <script>
                $('#cardTab').append(
                    '<a onclick="Quitar(this)" class="nav-item nav-link {{ $FormActual == 0 ? 'active' : 'disabled' }} tabSection-{{ $Tab }}" id="tab-{{ $Pregunta->secc_id }}" href="#pagetabe-{{ $Pregunta->secc_id }}"' +
                    'data-bs-toggle="tab" role="tab" aria-selected="true">' +
                    '<div class="wizard-step-icon" id="cardid">{{ $Tab }}</div>' +
                    '<div class="wizard-step-text">' +
                    '<div class="wizard-step-text-name colortexto">{{ $Pregunta->secc_nombre }}</div>' +
                    '</div>' +
                    '</a>'
                );
            </script>

            @if ($FormActual != 0)
                @csrf
                <input type="hidden" name="seccion" value="{{ $FormActual }}" class="d-none iseccion">
                </div>

                @if ($Fill)
                    <script>
                        $('.tabSection-' + '{{ $Tab }}').removeClass('disabled');
                        $('#FormTab-' + '{{ $Tab - 1 }}').addClass('enviado');
                    </script>
                    @php
                        $Fill = false;
                    @endphp
                @else
                    <div class="col-12 m-0 p-0 d-flex justify-content-end align-items-center mt-4 field idSiguiente">
                        <a type="button"
                            class="next btn bg-primary p-2 rounded-2 text-center justify-content-end btnNext"
                            style="color: white" tabItem="{{ $Tab - 1 }}" id="tabboton">
                            Siguiente&nbsp;&nbsp; <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                @endif
                </div>
            @endif



            <div class="card-body form-outer tab-pane fade tabPage-{{ $Tab }} {{ $FormActual == 0 ? ' show active' : '' }}"
                id="pagetabe-{{ $Pregunta->secc_id }}" role="tabpanel">
                <div id="FormTab-{{ $Tab }}" class="formSecundario row" novalidate
                    seccion="{{ $Pregunta->secc_id }}">
                    @php
                        $Tab++;
                    @endphp
        @endif
    @endif

    @php
        $DivDepende = '';
        $Dependiente = '';
        $ErrorMessage = '';
        
        if ($Pregunta->DEPENDE > 0) {
            $DivDepende = '<div class="col-12 ml-10" id="contenedor' . $Pregunta->preg_id . '"></div>';
            $Dependiente = 'dependiente';
        }
    @endphp

    <div class="col-sm-12 col-xl-6 col-md-6 m-0 row mt-3 form-outer">
        <div class="col-12 m-0 p-0 d-flex justify-content-between align-items-center" id="hija">
            <span class="text-black black small mt-1 jutify-content-end">{{ $Pregunta->preg_nombre }}</span>
            <div type="button" class="btn bg-info p-2 rounded-0 text-center justify-content-end"
                data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $Pregunta->PREG_AYUDA }}">
                <i class="fas fa-question black"></i>
            </div>
        </div>

        @switch($Pregunta->tipe_id)
            @case(2)
                @php
                    $ErrorMessage = 'Seleccione una opción';
                    //$selecciones[] = $Pregunta->preg_id;
                    $idPregunta;
                    if (isset($Pregunta->pred_id)) {
                        $idPregunta = $Pregunta->pred_id;
                    } else {
                        $idPregunta = $Pregunta->preg_id;
                    }
                    $options = DB::select('SELECT opciones.opci_id, opciones.opci_nombre FROM opciones, pregunta_opcion WHERE pregunta_opcion.opci_id = opciones.opci_id AND preg_id = ?', [$idPregunta]);
                @endphp
                <select class="form-control {{ $Dependiente }}" id='campoPregunta{{ $idPregunta }}'
                    name='campoPregunta[{{ $idPregunta }}]'>
                    <option value="0" selected>Seleccionar</option>
                    @foreach ($options as $option)
                        <option value="{{ $option->opci_id }}">{{ $option->opci_nombre }}</option>
                    @endforeach

                </select>
            @break
          @case(3)
                @php $ErrorMessage = 'Complete este campo'; @endphp
                <input type='text' class='form-control {{ $Dependiente }}' 
                id='campoPregunta{{ $Pregunta->preg_id }}' required
                    name='campoPregunta[{{ $Pregunta->preg_id }}]' min='0' max='10000000' value="{{ $Pregunta->perd_respuesta }}">
            @break
            @case(4)
                @php $ErrorMessage = 'Ingrese un valor'; @endphp
                <input type='number' class='form-control {{ $Dependiente }} {{ $Pregunta->vali_clase }}' required
                    id='campoPregunta{{ $Pregunta->pred_id }}' name='campoPregunta[{{ $Pregunta->pred_id }}]' min='0'
                    max='10000000' step='1' value="{{ $Pregunta->perd_respuesta }}">
            @break
            @case(5)
                @php $ErrorMessage = 'Ingrese un valor'; @endphp
                <input type='number' class='form-control {{ $Dependiente }} {{ $Pregunta->vali_clase }}' required
                    id='campoPregunta{{ $Pregunta->pred_id }}' name='campoPregunta[{{ $Pregunta->pred_id }}]' min='0'
                    max='10000000' step=".01" value="{{ $Pregunta->perd_respuesta }}">
            @break
            @case(6)
                @php $ErrorMessage = 'Seleccione una fecha valida'; @endphp
                <input type="date" class='form-control {{ $Dependiente }}' required
                    id='campoPregunta{{ $Pregunta->pred_id }}' onkeydown="return false" max="{{ date('Y-m-d') }}"
                    name='campoPregunta[{{ $Pregunta->pred_id }}]' value="{{ $Pregunta->perd_respuesta }}">
            @break
            @case(7)
                @php $ErrorMessage = 'Adjunte un archivo'; @endphp
                <div class="custom-file p-0 mb-3">
                    <input type="file" class="form-control" id='campoPreguntaAdjunto{{ $Pregunta->preg_id }}'
                        multiple="multiple" name='campoPreguntaAdjunto[{{ $Pregunta->preg_id }}][]' accept="image/*"
                        value="{{ $Pregunta->perd_respuesta }}">
                </div>
            @break
            @case(8)
                @php $ErrorMessage = 'Ingrese un valor'; @endphp
                <textarea class="form-control" id='campoPregunta{{ $Pregunta->pred_id }}' required
                    name='campoPregunta[{{ $Pregunta->pred_id }}]'>{{ $Pregunta->perd_respuesta }}</textarea>
            @break
            @case(9)
                @php $ErrorMessage = 'Adjunte un archivo'; @endphp
                <div class="custom-file p-0 mb-3">
                    <input type="file" class="form-control" id='campoPreguntaAdjunto{{ $Pregunta->pred_id }}' required
                        name='campoPreguntaAdjunto[{{ $Pregunta->pred_id }}]'
                        onchange="readURL(this, '#LabelP{{ $Pregunta->pred_id }}', '#campoPreguntaAdjunto{{ $Pregunta->pred_id }}')"
                        accept="application/pdf" value="{{ $Pregunta->perd_respuesta }}">
                </div>
            @break
            @case(10)
                @php
                    $ErrorMessage = 'Seleccione una opción';
                    //array_push($selecciones, $Pregunta->pred_id);
                @endphp
                <select multiple class="selectpicker form-control {{ $Dependiente }}"
                    id='campoPregunta{{ $Pregunta->pred_id }}' name='campoPregunta[{{ $Pregunta->pred_id }}]'
                    required>
                    <option disabled value="">Seleccionar</option>
                </select>
            @break
            @default
        @break
    @endswitch

    <div class="invalid-feedback small">
        {{ $ErrorMessage }}
    </div>


    </div>

    {!! $DivDepende !!}

    @if ($Pregunta->perd_respuesta && $Pregunta->tipe_id == 2)
        <script>
            GetHijas('#campoPregunta{{ $Pregunta->preg_id }}', {{ $Pregunta->perd_respuesta }}, 0)
        </script>
    @endif

    @php
    $FormActual = $Pregunta->secc_id;

    if (isset($Pregunta->perd_respuesta)) {
        $Fill = true;
    }
    @endphp

    @endforeach

    <script>
        Console.log("Entra");
        if (!$('.tabSection-' + '{{ $Tab - 1 }}').hasClass('disabled')) {
            $('.tabSection-' + '{{ $Tab }}').removeClass('disabled');
        }

        bootstrapValidate('.dui', 'max:10: El formato es invalido');
        bootstrapValidate('.placa', 'max:9: El formato es invalido');
        bootstrapValidate('.correo', 'El formato es invalido');

        $(document).ready(function() {
            $('.dui').mask('00000000-0', {
                placeholder: '000000000-0'
            });
            $('.placa').mask('P000-000', {
                placeholder: 'P000-000'
            });
            $('.correo').mask(
                ' /^(([^<>()\[\]\\.,;:\s@”]+(\.[^<>()\[\]\\.,;:\s@”]+)*)|(“.+”))@((\[[0–9]{1,3}\.[0–9]{1,3}\.[0–9]{1,3}\.[0–9]{1,3}])|(([a-zA-Z\-0–9]+\.)+[a-zA-Z]{2,}))$/',
                placeholder: 'email@email.com')
        });
    </script>
