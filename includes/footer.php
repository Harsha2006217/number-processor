    </main>
    
    <!-- Footer -->
    <footer class="footer mt-5 py-4 bg-gradient-primary text-white">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">
                        <i class="fas fa-calculator me-2"></i>Number Processor
                    </h5>
                    <p class="mb-0">
                        A world-class number processing system with beautiful interface 
                        and advanced algorithms.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="mt-3 mt-md-0">
                        <span class="me-3">
                            <i class="fas fa-code me-1"></i> Powered by PHP & Bootstrap
                        </span>
                        <span>
                            <i class="fas fa-heart me-1 text-danger"></i> Made with passion
                        </span>
                    </div>
                    <div class="mt-2">
                        <small>
                            © <?php echo date('Y'); ?> Number Processor v1.0 - All algorithms implemented
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="js/script.js"></script>
    
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Auto-focus input
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('numberInput');
            if (input) input.focus();
        });
    </script>
</body>
</html>