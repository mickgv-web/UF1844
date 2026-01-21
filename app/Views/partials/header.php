<?php 
$current = $_GET['url'] ?? ''; 
?>

<header class="ui stackable menu">
    <div class="ui container">

        <!-- Logo -->
        <a href="<?= url('/') ?>" class="header item <?= $current === '' ? 'active' : '' ?>">
            <i class="utensils icon"></i>
            <strong>ResRest App</strong>
        </a>

        <?php if (\Core\Auth::check()): ?>

            <a href="<?= url('reservas') ?>" 
               class="item <?= $current === 'reservas' ? 'active' : '' ?>">
                <i class="list icon"></i>
                Mis Reservas
            </a>

            <a href="<?= url('reservas/create') ?>" 
               class="item <?= $current === 'reservas/create' ? 'active' : '' ?>">
                <i class="calendar plus icon"></i>
                Nueva Reserva
            </a>

        <?php endif; ?>

        <div class="right menu">

            <?php if (\Core\Auth::check()): ?>

                <div class="ui simple dropdown item">
                    <i class="user icon"></i>
                    <?= htmlspecialchars(\Core\Auth::user()->nombre) ?>
                    <i class="dropdown icon"></i>

                    <div class="menu">
                        <a class="item" href="<?= url('reservas') ?>">
                            <i class="list icon"></i> Mis Reservas
                        </a>
                        <a class="item" href="<?= url('reservas/create') ?>">
                            <i class="calendar plus icon"></i> Nueva Reserva
                        </a>
                        <div class="divider"></div>
                        <a class="item" href="<?= url('auth/logout') ?>">
                            <i class="sign-out icon"></i> Salir
                        </a>
                    </div>
                </div>

            <?php else: ?>

                <a href="<?= url('auth/login') ?>" 
                   class="item <?= $current === 'auth/login' ? 'active' : '' ?>">
                    <i class="sign-in icon"></i>
                    Entrar
                </a>

            <?php endif; ?>

        </div>

    </div>
</header>