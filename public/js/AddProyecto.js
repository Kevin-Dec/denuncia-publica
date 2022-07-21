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

    const apiKey = "AAPK93cad47d0d37438d867eaeff48dcc4aehXewU-cUAD4p1DacCZ0mwbPY9o7kuKgr2qySd5oW0JJIkKsCOe51Pxu483dUt8VE";
    const map = L.map("map").setView([13.741173313616805, -89.21090358462855], 14);
    L.esri.basemapLayer('ImageryClarity').addTo(map);
    var tails = L.esri
        .featureLayer({
            url: "https://geoportal.snet.gob.sv/server/rest/services/sig_ccanales/CapasVIGEA2022/MapServer/30"
        })
        .addTo(map);
    tails.bindPopup(function(layer) {
        return L.Util.template("<b>{MUNIC}</b><br>{NOM_DPTO}</br>", layer.feature.properties);

    });
    const layerGroup = L.layerGroup().addTo(map);
    tails.on("click", function(e) {
        results.clearLayers();
        var prueba = document.getElementById("campoPregunta192");
        prueba.value = e.layer.feature.properties.MUNIC;
        var prueba2 = document.getElementById("campoPregunta159");
        prueba2.value = e.layer.feature.properties.NOM_DPTO;
        var prueba3 = document.getElementById("campoPregunta191");
        prueba3.value = e.latlng.lng + "," + e.latlng.lat;

    });
    const searchControl = L.esri.Geocoding.geosearch({
        position: "topright",
        placeholder: "Ingrese dirección o coordenadas",
        useMapBounds: false,
        zoomToResult: false,
        providers: [
            L.esri.Geocoding.arcgisOnlineProvider({
                apikey: apiKey,
            })
        ]
    }).addTo(map);

    const results = L.layerGroup().addTo(map);

    searchControl.on("results", function(data) {
        results.clearLayers();
        map.setView(data.results[0].latlng, 14);
        results.addLayer(L.marker(data.results[0].latlng));
        console.log(data);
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


// function Quitar(item) {
//     console.log("Hola");
//     $(item).removeClass('bg-danger');
// }

function QuitarRequired() {
    $('.enviado input').removeAttr("required");
}