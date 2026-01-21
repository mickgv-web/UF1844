<?php $title = 'Bienvenido'; ?>

<div class="ui container" style="margin-top: 3rem;">

    <?php if (!$logueado): ?>

        <h1 class="ui center aligned header">
            Bienvenido al sistema de reservas
        </h1>

        <p class="ui center aligned">
            Regístrate o inicia sesión para reservar una mesa.
        </p>

        <div class="ui two column stackable grid" style="margin-top: 3rem;">
            <div class="column center aligned">
                <a href="<?= url('auth/login') ?>" class="ui huge primary button">
                    <i class="sign in icon"></i>
                    Entrar
                </a>
            </div>

            <div class="column center aligned">
                <a href="<?= url('auth/register') ?>" class="ui huge teal button">
                    <i class="user plus icon"></i>
                    Registrarse
                </a>
            </div>
        </div>

    <?php else: ?>

        <h1 class="ui center aligned header">
            Hola de nuevo
        </h1>

        <p class="ui center aligned">
            ¿Qué quieres hacer hoy?
        </p>

        <div class="ui two column stackable grid" style="margin-top: 3rem;">

            <div class="column center aligned">
                <a href="<?= url('reservas/create') ?>" class="ui huge green button">
                    <i class="calendar plus icon"></i>
                    Nueva Reserva
                </a>
            </div>

            <div class="column center aligned">
                <a href="<?= url('reservas') ?>" class="ui huge blue button">
                    <i class="list icon"></i>
                    Mis Reservas
                </a>
            </div>

        </div>

    <?php endif; ?>

</div>
