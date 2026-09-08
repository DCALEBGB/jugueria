<?php
// footer 
?>

    </div>
    <footer class="mt-5 py-3 text-center text-muted" style="border-top: 1px solid #f0d0e8; font-size: 0.85rem;">
        <i class="fas fa-leaf" style="color:#EF007E;"></i>
        FrutaFresh &copy; <?= date('Y') ?> —
        Panel Administrativo
        <span class="mx-2">|</span>
        <i class="fas fa-user" style="color:#EF007E;"></i>
        <?= htmlspecialchars($_SESSION['nombre']) ?>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

</body>
</html>