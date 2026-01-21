<?php if (!empty($_SESSION['success'])): ?>
    <div class="ui positive message">
        <i class="close icon"></i>
        <div class="header">
            <?= $_SESSION['success'] ?>
        </div>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="ui negative message">
        <i class="close icon"></i>
        <div class="header">
            <?= $_SESSION['error'] ?>
        </div>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
