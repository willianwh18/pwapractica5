<?php
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card border-danger mt-5">
            <div class="card-body text-center">
                <h2 class="card-title text-danger mb-3">
                    <i class="bi bi-exclamation-triangle"></i> Acceso Denegado
                </h2>
                <p class="card-text">No tienes permisos para acceder a esta página.</p>
                <a href="<?php echo SITE_URL; ?>pages/dashboard.php" class="btn btn-primary mt-3">
                    <i class="bi bi-house"></i> Ir al Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
