var map;
var geocoder;
var drawingmanager;
var rutaAnterior = null;
var validator;
var direccion = "";
var areaPoligono = 0;
var contador = 1;
var urlAnalisis;
var urlPreguntas;
var Urls;
var Url;
var ping = null;
var lat, lng;
var coordenadas;


$("body").on("change", ".dependiente", function() {

    let idOpcion = $(this).val();

    if (idOpcion > 0) {
        GetHijas(this, idOpcion);
    }
});

function GetHijas(item, Opcion, loading = 1) {
    let idItem = $(item).attr("id");
    var idPregunta = idItem.replace("campoPregunta", "");
    $("#contenedor" + idPregunta).html('<div class="spinner-border text-warning small mt-1" role="status"></div>');
    let url = urlPreguntas + "/" + idPregunta + '/' + Opcion + '/' + $(item).closest('form').attr('seccion') + '/' + loading;
    console.log(url);
    $("#contenedor" + idPregunta).load(url);

}

function validacion() {
    try {
        $('.dui').mask('00000000-0', {
            placeholder: '000000000-0'
        });
        $('.placa').mask('P000-000', {
            placeholder: 'P000-000'
        });
        $('.celular').mask('B000-0000', {
            'translation': { B: { pattern: /[2|6|7*]/ } },

            placeholder: '####-####'
        });
    } catch (error) {
        console.log(error);
    }

}

function setUrls(urlanalisis, urlpreguntas, urls, url) {
    urlAnalisis = urlanalisis;
    urlPreguntas = urlpreguntas;
    Urls = urls;
    Url = url;
}


function initMap(id) {

    var map = new google.maps.Map(document.getElementById('map'), {
        center: {
            lat: 13.708425,
            lng: -88.927586
        },
        zoom: 9,
    });
    var kmlLayer = new google.maps.KmlLayer({
        url: 'https://kmltecnologias101.000webhostapp.com/MapESA.kmz',
        map: map
    });
    kmlLayer.addListener('click', function(kmlEvent) {
        var lat = kmlEvent.latLng.lat();
        var lng = kmlEvent.latLng.lng();
        var info = kmlEvent.featureData.snippet;
        var infodetalle = info.split(":");
        var muni = infodetalle[4];
        var depa = infodetalle[2];
        coordenadas = `${lat},${lng}`;
        $(`#campoPregunta${id}`).val(coordenadas);
        $(`#campoPregunta159`).val(depa);
        $(`#campoPregunta192`).val(muni);
    });   

}

function MostrarMapa(id) {
    let idMap = $('#map').attr('idMapa');
    $(idMap).val(idMap);
    $('#map').removeClass('d-none').addClass('d-block');
    initMap(id);
}

function VerificarProyecto(Url, IdForm) {

    $('input').prop('required', true);
    var formS = $('.formSecundario');
    var form = $(IdForm)[0];
    $(formS).each(function(items_list) {

        if (!formS[items_list].checkValidity()) {
            let seccion = $(formS[items_list]).attr('seccion');
            console.log(seccion);
            formS[items_list].classList.add('was-validated');

            $('#tab-' + seccion).addClass('bg-danger');
        }
    });

    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        ShowAlert('Error', 'Tiene campos sin llenar en el formulario', 'error');
    } else {
        return SendInfoForm(Url, IdForm);
    }
}

function SendInfoForm(Url, IdForm) {
    window.location.href = Url;
}


function Quitar(item) {
    $(item).removeClass('bg-danger');
}

function QuitarRequired() {
    $('.enviado input').removeAttr("required");
}