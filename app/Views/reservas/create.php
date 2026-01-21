<?php $title = 'Crear Reserva'; ?>

<h2 class="ui header"><?= $title ?></h2>

<form class="ui form" action="<?= url('reservas/store') ?>" method="POST">

    <!-- Inyectamos BASE_URL para el JS -->
    <script>
        const BASE_URL = "<?= BASE_URL ?>";
    </script>

    <!-- Calendario visual -->
    <div class="field">
        <label>Fecha</label>
        <div class="ui calendar" id="calendar">
            <div class="ui fluid input left icon">
                <i class="calendar icon"></i>
                <input type="text" id="fecha" name="fecha" placeholder="Selecciona un día" autocomplete="off">
            </div>
        </div>
    </div>

    <!-- Mesas -->
    <div class="field">
        <label>Mesas disponibles</label>
        <div id="mesas" class="ui stackable buttons"></div>
        <input type="hidden" name="mesa_id" id="mesa_id">
    </div>

    <!-- Tramos -->
    <div class="field">
        <label>Tramos disponibles</label>
        <div id="tramos" class="ui stackable buttons"></div>
        <input type="hidden" name="tramo_horario_id" id="tramo_id">
    </div>

    <!-- Botón reservar -->
    <button type="submit" class="ui primary disabled button" id="btnReservar">
        Reservar
    </button>

</form>

<!-- Cargar JS específico -->
<script src="<?= asset('js/reservas.js') ?>"></script>
