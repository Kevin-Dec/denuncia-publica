@php
    $FormActual = 0;
    $Tab = 1;
    $Fill = false;
    $selecciones = [];
@endphp

<div class="pro" style="width: auto">
    <div class="ste nav nav-pills nav-justified flex-row flex-xl-row nav-wizard" id="cardTab" role="tablist"></div>
</div>

<div class="tab-content row m-0" id="cardTabContent">
    @include('preguntas.form-respuestas')
</div>

