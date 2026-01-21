<?php $title = 'Mis Reservas'; ?>

<h2 class="ui header"><?= $title ?></h2>

<?php if (count($reservas) === 0): ?>

    <div class="ui placeholder segment">
        <div class="ui header">Aún no tienes reservas</div>
        <a href="<?= url('reservas/create') ?>" class="ui primary button">
            Crear mi primera reserva
        </a>
    </div>

<?php else: ?>

<div class="ui cards">

    <?php foreach ($reservas as $r): ?>

        <?php
        // Fecha humana
        $fechaObj = new DateTime($r->fecha);
        $fechaHumana = (new IntlDateFormatter(
            'es_ES',
            IntlDateFormatter::LONG,
            IntlDateFormatter::NONE
        ))->format($fechaObj);
        ?>

        <div class="ui card" style="width: 100%;">

            <div class="content">

                <div class="header" style="margin-bottom: .5rem;">
                    <em>Reserva para el día</em> <?= $fechaHumana ?>
                </div>

                <div class="ui label green" style="margin-bottom: 1rem;">
                    <?= $r->tramo->nombre ?>
                </div>

                <div class="description">
                    <p><strong>Mesa:</strong> <?= $r->mesa->numero ?></p>
                    <p><strong>Plazas:</strong> <?= $r->mesa->plazas ?></p>
                </div>

            </div>

            <div class="extra content" style="text-align: right;">
                <a href="<?= url('reservas/delete/' . $r->reserva_id) ?>"
                   class="ui red basic tiny button">
                    Cancelar
                </a>
            </div>

        </div>

    <?php endforeach; ?>

</div>

<?php endif; ?>
