<header class="main-header">
    <div class="header-content">
        <p class="logo">MyStore</p>
        <button id="menuToggle" class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
        <nav class="main-nav" aria-label="Primary">
            <ul class="nav-links">
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="products.php" class="nav-link">Products</a></li>
                <li><a href="cart.php" class="nav-cart-link nav-link">Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a></li>
                <li><a href="add.php" class="nav-add-link nav-link">Add Product</a></li>
            </ul>
        </nav>
    
    </div>
</header>
<script>
// Centralized site-wide navigation toggle (mobile only)
(function(){
    function ready(fn){
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
        else fn();
    }

    ready(function(){
        var menuToggle = document.getElementById('menuToggle');
        var mainNav = document.querySelector('.main-nav');
        if (!menuToggle || !mainNav) return;

        function closeMenu(){
            mainNav.classList.remove('active');
            menuToggle.setAttribute('aria-expanded', 'false');
            document.removeEventListener('click', onDocClick);
            document.removeEventListener('keydown', onKeyDown);
        }

        function openMenu(){
            mainNav.classList.add('active');
            menuToggle.setAttribute('aria-expanded', 'true');
            // attach outside click after opening
            setTimeout(function(){ document.addEventListener('click', onDocClick); }, 0);
            document.addEventListener('keydown', onKeyDown);
        }

        function onDocClick(e){
            if (!mainNav.contains(e.target) && !menuToggle.contains(e.target)) {
                closeMenu();
            }
        }

        function onKeyDown(e){
            if (e.key === 'Escape' || e.key === 'Esc') closeMenu();
        }

        menuToggle.addEventListener('click', function(e){
            e.stopPropagation();
            var isSmall = window.matchMedia('(max-width: 768px)').matches;
            if (!isSmall) return; // only on small screens
            if (mainNav.classList.contains('active')) closeMenu(); else openMenu();
        });
    });
})();
</script>