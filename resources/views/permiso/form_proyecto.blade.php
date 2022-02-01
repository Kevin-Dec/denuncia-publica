<form class="card" id="FormPermiso">
    <div class="card-body">
        @csrf
        <div class="col-12 mb-2">
            <div class="small text-justify">
                <b><span class="black">Dibuje el area del terreno donde estará ubicado su proyecto marcando en
                        el mapa los puntos colindantes.</span>
                    <span class="text-danger"> Si desea corregir el area, simplemente vuelva a dibujar en el mapa y
                        automaticamente se borrará el anterior</span></b>
            </div>
            <div id="map" variable="#coordenadas"></div>
            <input name="coordenadas" id="coordenadas" type="hidden">
            <div class="small text-justify mt-1 mb-1">
                <b>
                    <span id="AreaProyecto" class="text-green">s</span>
                </b>
            </div>
            <div class="col-12 p-0 m-0">
                <textarea name="CoordenadasVigea" type="text" class="form-control mt-2 d-none"
                    id="CoordenadasVigea"></textarea>
                <div class="invalid-feedback small">
                    Selecciona la ubicación en el mapa
                </div>
            </div>
        </div>


        <style>
            .scrolling-wrapper {
                overflow-x: auto;
            }

        </style>
        <div class="col-12 p-0 m-0 row" id="divPreguntas">

        </div>

        <div class="col-12 m-0 p-0 row mt-3 mb-3">
            <div class="font-weight-bold">- Sensibilidad al medio</div>
            <hr class="sidebar-divider colorSea col-12 justify-content-start m-0">
        </div>
        <div class="col-12 p-0 m-0" id="divDVigea"></div>

        <button class="btn btn-success" type="button" onclick="MakeRequestData('{{ route('guardar-permiso') }}', '#bodyContent', true, '', 'POST',
        2, '#FormPermiso', true)">
            <i class="fas fa-save"></i> &nbsp; Guardar
        </button>
    </div>
</form>


<script src="{{ asset('js/AddProyecto.js') }}"></script>


<script async defer
src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB_KBybVlLgRyMt_P6Ky5_IMtnptXpvCUU&signed_in=true&libraries=drawing&callback=initMap">
</script>

<script>
    // @foreach ($Forms as $item)
        // // @if ($item->form_id == $Permiso->form_id)
            // $('#SelectForm').append('<option value="{{ $item->form_id }}" selected>{{ $item->form_nombre }}</option>');
            MakeRequestData('{{ route('preguntas-form', [15]) }}', '#divPreguntas' );
        // @else
            // $('#SelectForm').append('<option value="{{ $item->form_id }}">{{ $item->form_nombre }}</option>');
            // @endif
        // @endforeach

    setUrls("", "{{ route('get-preguntas-hijas') }}", "{{ route('prem-save-preguntas') }}",
        "{{ route('prem-save-pregunta') }}");



    $('body').on('click', '.btnNext', function() {

        $('input').prop('required', false);

        let tab = $(this).attr('tabItem');
        let next = (parseInt(tab) + 1);
        let item = '.tabSection-' + next;

        $('.tabPage-' + tab).removeClass('active show');
        $('.tabPage-' + next).addClass('active show');
        $(item).removeClass('disabled');
        $('.tabSection-' + tab).removeClass('active');
        $(item).addClass('active');
        $('.formSecundario').removeAttr("required");

        SetDataResult(this, 3, '');
        $('#FormTab-' + tab).addClass('enviado');

        console.log($(this).attr('tabItem'));
        $("html,body").animate({
            scrollTop: $('.tabSection-' + tab).offset().top
        }, 1000);
        MakeRequestData('{{ route('prem-save-preguntas') }}', '', false, '', 'POST', 2, '#FormTab-' + tab);
    });

    $('body').on('change', '.enviado input', function() {
        console.log('Mensaje');
        MakeRequestData('{{ route('prem-save-pregunta') }}', '', false, '', 'POST', 2, '', false, false,
            ['seccion/' + $(this).closest('form').attr('seccion'), 'nombre/' + $(this).attr('id').replace(
                'campoPregunta', ''), 'valor/' + $(this).val()]);
    });
</script>
