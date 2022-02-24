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
    $("#contenedor" + idPregunta).load(url);

}

function validacion() {
    try {
        console.log("Entra");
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
    console.log(urls, url);
    urlAnalisis = urlanalisis;
    urlPreguntas = urlpreguntas;
    Urls = urls;
    Url = url;
}

// initMap();
function realizaProceso(valorCaja1) {
    var parametros = {
        "valorCaja1": valorCaja1
    };
    $.ajax({
        data: parametros,
        url: 'validarMunicipio' + valorCaja1,
        type: 'get',
        success: function() {
            alert("Sirve");
        },
        error: function() {
            alert("No sirve");
        }
    });
}

function initMap(id) {

    map = new google.maps.Map(document.getElementById('map'), {
        center: {
            lat: 13.708425,
            lng: -88.927586
        },
        zoom: 9,
        mapTypeId: 'hybrid'
    });

    map.addListener("click", (e) => {
        $(`#campoPregunta${id}`).val(' ');
        if (ping) {
            ping.setMap(null);
        }

        let idinput = $('#map').attr('variable');
        $(idinput).val(e.latLng);

        ping = new google.maps.Marker({
            position: e.latLng,
            map,
            title: "Hello World!",
        });

        lat = ping.getPosition().lat();
        lng = ping.getPosition().lng();
        var latlng = {
            lat: ping.getPosition().lat(),
            lng: ping.getPosition().lng()
        };
        coordenadas = `${lat},${lng}`;
        var geocoder = new google.maps.Geocoder;
        geocoder.geocode({
                'location': latlng
            }, function(results, status) {
                if (status === google.maps.GeocoderStatus.OK) {
                    if (results[1]) {
                        if (results[1].address_components[1].long_name != 'El Salvador') {
                            console.log(results[1].address_components[1].long_name);
                            $(`#campoPregunta${id}`).val(coordenadas);

                            this.realizaProceso(results[1].address_components[1].long_name);
                        } else {
                            alert("Ingrese un punto valido");
                        }
                    }
                }
            }


        )
    });



    var radioBase = new google.maps.Circle({
        // strokeColor: '#FF0000',
        // strokeOpacity: 0.8,
        strokeWeight: 0,
        fillColor: 'gray',
        fillOpacity: 0.35,
        center: {
            lat: 13.98823513722932,
            lng: -89.64003246277571
        },
        radius: 500
    });
    radioBase.setMap(map);
}

function MostrarMapa(id) {
    let idMap = $('#map').attr('idMapa');
    $(idMap).val(idMap);
    $('#map').removeClass('d-none').addClass('d-block');
    initMap(id);
}

// function initMap() {
//     map = new google.maps.Map(document.getElementById('map'), {
//       zoom: 20,
//       center: {lat:13.708425, lng: -88.927586},
//       mapTypeId: 'hybrid'
//     });

//     map.addListener("click", (e) => {    
//       placeMarkerAndPanTo(e.latLng, map);
//     });
//   }

//   function placeMarkerAndPanTo(latLng, map) {
//     new google.maps.Marker({
//       position: latLng,
//       map,
//     });
//     map.panTo(latLng);
//     console.log(latLng);
//   }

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
    /*LoadingAlert();
    var Form = $(IdForm)[0];
    var FormSend = new FormData(Form);

    $.ajax({
        type: "GET",
        url: Url,
        data: FormSend,
        cache: false,
        processData: false,
        contentType: false,
        timeout: 800000,
        async: true,
        success: function(response) {
            ShowAlert('Exito', 'El proceso se ha realizado correctamente','success', false);

        },
        error: function(response){
            console.log(response);
            let r = jQuery.parseJSON(response.responseText);
            if(r.message.includes('^')){
                ShowAlert('Error', r.message.replace('^',''),'error');
            }else{
                ShowAlert('Error', 'Ocurrio un error al procesar la solicitud.','error');
            }
            return false;
        }
    }); */
}


function Quitar(item) {
    $(item).removeClass('bg-danger');
}

function QuitarRequired() {
    $('.enviado input').removeAttr("required");
}