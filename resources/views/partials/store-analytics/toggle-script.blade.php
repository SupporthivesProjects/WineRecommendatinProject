    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function (button) {

                const targetSelector = button.getAttribute('data-bs-target');
                const target = document.querySelector(targetSelector);
                const icon = button.querySelector('.fs-4');

                if (!target || !icon) return;

                target.addEventListener('show.bs.collapse', function () {
                    icon.textContent = '−';
                });

                target.addEventListener('hide.bs.collapse', function () {
                    icon.textContent = '+';
                });

            });

        });
        </script>
