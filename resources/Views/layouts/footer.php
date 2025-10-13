<footer class="text-center py-3 bg-white border-top small text-muted" style="margin-left:240px;">
   SER - Sistema de Engajamento e Resultados &copy; <?= date('Y') ?> – Todos os direitos reservados.
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/public/js/script.js"></script>
</body>
</html>
<style>
body.sidebar-collapsed footer {
    margin-left: 60px !important;
}
body:not(.sidebar-collapsed) footer {
    margin-left: 240px;
}
</style>