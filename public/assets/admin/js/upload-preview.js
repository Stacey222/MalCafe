document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-upload-preview]').forEach(function (group) {
        var input = group.querySelector('input[type="file"]');
        var preview = group.querySelector('[data-upload-preview-image]');
        var reset = group.querySelector('[data-upload-reset]');

        if (!input || !preview || !reset) {
            return;
        }

        input.addEventListener('change', function () {
            var file = input.files && input.files[0];

            if (!file) {
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            reset.classList.remove('d-none');
        });

        reset.addEventListener('click', function () {
            input.value = '';
            preview.removeAttribute('src');
            preview.classList.add('d-none');
            reset.classList.add('d-none');
        });
    });
});
