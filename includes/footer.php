    <?php
        // Check if we're on a dashboard page
        $current_page = basename($_SERVER['PHP_SELF']);
        $dashboard_pages = ['dashboard.php'];
        $is_dashboard = in_array($current_page, $dashboard_pages);
        
        if(!$is_dashboard): ?>
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-university"></i> MKU Smart Registration System</h5>
                    <p class="mb-0">Empowering education through technology and innovation.</p>
                </div>
                <div class="col-md-6 text-md-right">
                    <p class="mb-1"><i class="fas fa-envelope"></i> support@mku.edu</p>
                    <p class="mb-1"><i class="fas fa-phone"></i> +254 XXX XXX XXX</p>
                    <p class="mb-0"><i class="fas fa-map-marker-alt"></i> Nairobi, Kenya</p>
                </div>
            </div>
            <hr class="my-3">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Mount Kenya University. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    <?php endif; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/dark_mode.js"></script>
</body>
</html>