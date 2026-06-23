</div> 
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Script untuk mewarnai menu sidebar yang aktif
        document.addEventListener("DOMContentLoaded", function() {
            let currentUrl = window.location.href;
            let navLinks = document.querySelectorAll('.sidebar .nav-link');
            
            navLinks.forEach(function(link) {
                if(link.href === currentUrl) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>