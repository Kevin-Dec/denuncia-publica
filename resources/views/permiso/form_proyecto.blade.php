<form class="card" id="FormPermiso" novalidate>
    <div class="card-body">
        @csrf

        <style>
            .scrolling-wrapper {
                overflow-x: auto;
            }

        </style>
        <div class="col-12 p-0 m-0 row" id="divPreguntas">

        </div>

        <div class="col-12 p-0 m-0" id="divDVigea"></div>

        <div class="col-12 m-0 p-0 d-flex justify-content-end align-items-center mt-4 field ">
            <a type="button"
                class="btn colorSea text-white p-2 rounded-2 text-center justify-content-end" onclick="MakeRequestData('{{ route('guardar-permiso') }}', '#bodyContent', true, '', 'POST',
                1, '#FormPermiso', true)">
                <i class="fas fa-save"></i> &nbsp; Guardar
            </a>
        </div>
    </div>
</form>


<script src="{{ asset('js/AddProyecto.js') }}"></script>


<script>
    MakeRequestData('{{ route('preguntas-form', [15]) }}', '#divPreguntas');


    setUrls("", "{{ route('get-preguntas-hijas') }}", "{{ route('prem-save-preguntas') }}",
        "{{ route('prem-save-pregunta') }}");



    $('body').on('click', '.btnNext', function() {

        $('input').prop('required', true);

        let tab = $(this).attr('tabItem');
        let next = (parseInt(tab) + 1);
        let item = '.tabSection-' + next;

        // $('.tabPage-' + tab).removeClass('active show');
        // $('.tabPage-' + next).addClass('active show');
        $(item).removeClass('disabled');
        $('.tabSection-' + tab).removeClass('active');
        $('.tabSection-' + tab).removeClass('colorSea text-white');
        $(item).addClass('active');
        $(item).addClass('colorSea text-white');
        $('.formSecundario').removeAttr("required");

        SetDataResult(this, 3, '');
        $('#FormTab-' + tab).addClass('enviado');
        $("html,body").animate({
            scrollTop: $('.tabSection-' + tab).offset().top
        }, 1000);
        MakeRequestData('{{ route('prem-save-preguntas') }}', '', false, '', 'POST', 2, '#FormTab-' + tab);
    });

    $('body').on('change', '.enviado input', function() {
        MakeRequestData('{{ route('prem-save-pregunta') }}', '', false, '', 'POST', 2, '', false, false,
            ['seccion/' + $(this).closest('form').attr('seccion'), 'nombre/' + $(this).attr('id').replace(
                'campoPregunta', ''), 'valor/' + $(this).val()]);
    });

</script>
