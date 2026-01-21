<h2 class="ui header">Tramos Horarios</h2>

<table class="ui celled table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tramo</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($horarios as $h): ?>
            <tr>
                <td><?= $h->tramo_horario_id ?></td>
                <td><?= $h->nombre ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
