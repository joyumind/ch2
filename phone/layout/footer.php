    </div><!-- /.app-container -->
    
    <script>
    // تبديل الوضع الداكن/الفاتح
    function toggleTheme() {
        const html = document.documentElement;
        const currentTheme = html.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', newTheme);
        document.cookie = `theme=${newTheme}; path=/; max-age=31536000`;
    }
    </script>
    
    <?php if (isset($extraJs)): echo $extraJs; endif; ?>
</body>
</html>