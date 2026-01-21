<?php $title = 'Nueva Reserva'; ?>

<h2 class="ui header">
    <div class="content"><?= $title ?></div>
</h2>

<?php if (!empty($error)): ?>
    <div class="ui negative message">
        <div class="header">No se pudo completar la reserva</div>
        <p><?= $error ?></p>
    </div>
<?php endif; ?>

<form class="ui form" method="POST" action="<?= url('reservas/store') ?>" id="reservaForm">

    <div class="required field">
        <label><i class="calendar icon"></i> Fecha</label>
        <input type="date" name="fecha" required value="<?= date('Y-m-d') ?>">
    </div>

    <div class="required field">
        <label><i class="utensils icon"></i> Mesa</label>
        <select name="mesa_id" class="ui dropdown" required>
            <option value="">Selecciona una mesa</option>
            <?php foreach ($mesas as $m): ?>
                <option value="<?= $m->mesa_id ?>">
                    Mesa <?= $m->numero ?> (<?= $m->plazas ?> plazas)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="required field">
        <label><i class="clock outline icon"></i> Tramo horario</label>
        <select name="tramo_horario_id" class="ui dropdown" required>
            <option value="">Selecciona un tramo</option>
            <?php foreach ($horarios as $h): ?>
                <option value="<?= $h->tramo_horario_id ?>">
                    <?= $h->nombre ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button class="ui primary button" type="submit">
        <i class="check icon"></i>
        Reservar
    </button>
</form>

<div class="ui divider"></div>

<a href="<?= url('reservas') ?>" class="ui small button">
    <i class="arrow left icon"></i>
    Volver a mis reservas
</a>