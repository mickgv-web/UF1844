<h2 class="ui header">Listado de Mesas</h2>

<table class="ui celled table">
    <thead>
        <tr>
            <th>Nº Mesa</th>
            <th>Plazas</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($mesas as $m): ?>
            <tr>
                <td><?= $m->numero ?></td>
                <td><?= $m->plazas ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
