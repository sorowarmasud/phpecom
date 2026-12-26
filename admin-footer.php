</div> <!-- End Right Side Wrapper -->
    </div> <!-- End Main Wrapper -->

    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');

        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('hidden');
            });
        }

        function toggleSubmenu(menuId, arrowId) {
            const submenu = document.getElementById(menuId);
            const arrow = document.getElementById(arrowId);

            if (submenu) {
                submenu.classList.toggle('hidden');
            }
            if (arrow) {
                arrow.classList.toggle('rotate-90');
            }
        }
    </script>
</body>
</html>