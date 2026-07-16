</div> <!-- End of main-content -->
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom Admin JS -->
    <script>
        $(document).ready(function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
            
            // Get saved sidebar state from localStorage
            let sidebarClosed = localStorage.getItem('sidebarClosed') === 'true';
            
            // Apply saved state on page load
            if (sidebarClosed) {
                const sidebar = $('#sidebar');
                const mainContent = $('#main-content');
                
                if (window.innerWidth < 992) {
                    // Mobile view
                    sidebar.removeClass('mobile-visible');
                    $('.sidebar-backdrop').removeClass('show');
                } else {
                    // Desktop view
                    sidebar.addClass('collapsed');
                    mainContent.addClass('expanded');
                }
            }
            
            // Sidebar toggle functionality
            $('#sidebar-toggle').on('click', function() {
                const sidebar = $('#sidebar');
                const mainContent = $('#main-content');
                const backdrop = $('.sidebar-backdrop');
                
                // Toggle sidebar state
                sidebarClosed = !sidebarClosed;
                
                // Save state to localStorage
                localStorage.setItem('sidebarClosed', sidebarClosed);
                
                // Check if we're in mobile view
                if (window.innerWidth < 992) {
                    sidebar.toggleClass('mobile-visible');
                    backdrop.toggleClass('show');
                } else {
                    // Desktop view
                    sidebar.toggleClass('collapsed');
                    mainContent.toggleClass('expanded');
                }
            });
            
            // Close sidebar when clicking outside on mobile
            $('.sidebar-backdrop').on('click', function() {
                $('#sidebar').removeClass('mobile-visible');
                $(this).removeClass('show');
                sidebarClosed = true;
                localStorage.setItem('sidebarClosed', true);
            });
            
            // Keep sidebar closed when clicking on sidebar links
            $('.sidebar .nav-link').on('click', function(e) {
                // Don't change the sidebar state when clicking links
                // Just maintain current state
                if (sidebarClosed) {
                    // If we're in mobile view
                    if (window.innerWidth < 992) {
                        $('#sidebar').removeClass('mobile-visible');
                        $('.sidebar-backdrop').removeClass('show');
                    }
                }
            });
            
            // Handle window resize
            $(window).resize(function() {
                const sidebar = $('#sidebar');
                const mainContent = $('#main-content');
                const backdrop = $('.sidebar-backdrop');
                
                if (window.innerWidth >= 992) {
                    // Switch to desktop view
                    sidebar.removeClass('mobile-visible');
                    backdrop.removeClass('show');
                    
                    // Maintain collapsed state if it was collapsed
                    if (sidebarClosed) {
                        sidebar.addClass('collapsed');
                        mainContent.addClass('expanded');
                    } else {
                        sidebar.removeClass('collapsed');
                        mainContent.removeClass('expanded');
                    }
                } else {
                    // Switch to mobile view
                    if (sidebarClosed) {
                        sidebar.removeClass('mobile-visible');
                    } else {
                        mainContent.removeClass('expanded');
                    }
                }
            });
            
            // Add any other admin panel functionality here
        });
    </script>
</body>
</html>