        </div> </main>

    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-[1000] hidden md:hidden" onclick="toggleSidebar()"></div>

    <script src="../assets/bower_components/jquery/dist/jquery.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.toggle('active');
            overlay.classList.toggle('hidden');
        }

        // Safety script untuk library yang mungkin masih dipanggil di halaman CRUD
        $(document).ready(function() {
            if ($('.editor').length > 0 && typeof CKEDITOR !== 'undefined') {
                CKEDITOR.replace('editor');
            }
        });
    </script>
</body>
</html>
