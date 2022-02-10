@foreach ($Preguntas as $Pregunta)
    @if (!isset($hijas))
        @if ($FormActual != $Pregunta->secc_id)

<<<<<<< HEAD
        <script>
            $('#cardTab').append(
                '<a onclick="Quitar(this)" class="nav-item nav-link {{ $FormActual == 0 ? 'active' : 'disabled' }} tabSection-{{ $Tab }}" id="tab-{{ $Pregunta->secc_id }}" href="#pagetabe-{{ $Pregunta->secc_id }}"' +
=======
            <script>
                $('#cardTab').append(
                    '<a onclick="Quitar(this)" class="nav-item nav-link {{ $FormActual == 0 ? 'active' : 'disabled' }} tabSection-{{ $Tab }}" id="tab-{{ $Pregunta->secc_id }}" href="#pagetabe-{{ $Pregunta->secc_id }}"' +
>>>>>>> Eduardo
                    'data-bs-toggle="tab" role="tab" aria-selected="true">' +
                    '<div class="wizard-step-icon" id="cardid">{{ $Tab }}</div>' +
                    '<div class="wizard-step-text">' +
                    '<div class="wizard-step-text-name colortexto">{{ $Pregunta->secc_nombre }}</div>' +
                    '</div>' +
<<<<<<< HEAD
                '</a>'
            );
        </script>
=======
                    '</a>'
                );
            </script>
>>>>>>> Eduardo

            @if ($FormActual != 0)
                @csrf
                <input type="hidden" name="seccion" value="{{ $FormActual }}" class="d-none iseccion">
<<<<<<< HEAD
                </form>

                    @if ($Fill)
                        <script>
                        $('.tabSection-' + '{{ $Tab }}').removeClass('disabled');
                        $('#FormTab-' + '{{ $Tab - 1}}').addClass('enviado');

                        </script>
                        @php
                            $Fill = false;
                        @endphp
                    @else
                        <div class="col-12 m-0 p-0 d-flex justify-content-end align-items-center mt-4 field idSiguiente">
                            <a type="button" class="next btn bg-primary p-2 rounded-2 text-center justify-content-end btnNext"
                                style="color: white" tabItem="{{ $Tab - 1 }}" id="tabboton">
                                Siguiente&nbsp;&nbsp; <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    @endif
=======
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
                    <div id="map" class="my-4 d-none" idMapa="" variable="#coordenadas"></div>
                    <div class="col-12 m-0 p-0 d-flex justify-content-end align-items-center mt-4 field idSiguiente">
                        <a type="button"
                            class="next btn bg-primary p-2 rounded-2 text-center justify-content-end btnNext"
                            style="color: white" tabItem="{{ $Tab - 1 }}" id="tabboton">
                            Siguiente&nbsp;&nbsp; <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                @endif
>>>>>>> Eduardo
                </div>
            @endif



            <div class="card-body form-outer tab-pane fade tabPage-{{ $Tab }} {{ $FormActual == 0 ? ' show active' : '' }}"
                id="pagetabe-{{ $Pregunta->secc_id }}" role="tabpanel">
<<<<<<< HEAD
                <form id="FormTab-{{ $Tab }}" class="formSecundario row" novalidate
=======
                <div id="FormTab-{{ $Tab }}" class="formSecundario row" novalidate
>>>>>>> Eduardo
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
<<<<<<< HEAD

=======
        
>>>>>>> Eduardo
        if ($Pregunta->DEPENDE > 0) {
            $DivDepende = '<div class="col-12 ml-10" id="contenedor' . $Pregunta->preg_id . '"></div>';
            $Dependiente = 'dependiente';
        }
    @endphp

<<<<<<< HEAD
    <div class="col-sm-12 col-xl-6 col-md-6 m-0 row mt-3 form-outer" >
=======
    <div class="col-sm-12 col-xl-6 col-md-6 m-0 row mt-3 form-outer">
>>>>>>> Eduardo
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
                    min='0' max='10000000' value="{{ $Pregunta->perd_respuesta }}">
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
                    max='10000000' step='1' value="{{ $Pregunta->perd_respuesta }}">
            @break
            @case(5)
                @php $ErrorMessage = 'Ingrese un valor'; @endphp
                <input type='number' class='form-control {{ $Dependiente }} {{ $Pregunta->vali_clase }}' required
                    id='campoPregunta{{ $Pregunta->preg_id }}' name='campoPregunta[{{ $Pregunta->preg_id }}]' min='0'
                    max='10000000' step=".01" value="{{ $Pregunta->perd_respuesta }}">
            @break
            @case(6)
                @php $ErrorMessage = 'Seleccione una fecha valida'; @endphp
                <input type="date" class='form-control {{ $Dependiente }}' required
                    id='campoPregunta{{ $Pregunta->preg_id }}' onkeydown="return false" max="{{ date('Y-m-d') }}"
                    name='campoPregunta[{{ $Pregunta->preg_id }}]' value="{{ $Pregunta->perd_respuesta }}">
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
                <textarea class="form-control" id='campoPregunta{{ $Pregunta->preg_id }}'   
                    name='campoPregunta[{{ $Pregunta->preg_id }}]'>{{ $Pregunta->perd_respuesta }}</textarea>
            @break
            @case(9)
                @php $ErrorMessage = 'Adjunte un archivo'; @endphp
                <div class="custom-file p-0 mb-3">
                    <input type="file" class="form-control" id='campoPreguntaAdjunto{{ $Pregunta->preg_id }}' required
                        name='campoPreguntaAdjunto[{{ $Pregunta->preg_id }}]'
                        onchange="readURL(this, '#LabelP{{ $Pregunta->preg_id }}', '#campoPreguntaAdjunto{{ $Pregunta->preg_id }}')"
                        accept="application/pdf" value="{{ $Pregunta->perd_respuesta }}">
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
                        <button type="button" class="btn btn-sm btn-primary w-100 h-100"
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
                    min='0' max='10000000' value=" {{ $Pregunta->perd_respuesta }} ">
                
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
        if (!$('.tabSection-' + '{{ $Tab - 1 }}').hasClass('disabled')) {
            $('.tabSection-' + '{{ $Tab }}').removeClass('disabled');
        }
    </script>
    <script>
        @foreach ($departamento as $Opcion)
            $("#campoPregunta159").append('<option value="{{ $Opcion->DEPA_ID }}">{{ $Opcion->DEPA_NOMBRE }}</option>');
        @endforeach
        $(document).ready(function () {
            $(document).on('change', '#campoPregunta159', function(e) {
                console.log('asdsa  ');
                e.preventDefault();
                let url = "get/" + $('#campoPregunta159').val();
                $.ajax({
                    type: "GET",
                    url: url,
                    success: function(response) {
                        $('#campoPregunta192').html(response);
                    }
                });
            });
        });

    </script>
