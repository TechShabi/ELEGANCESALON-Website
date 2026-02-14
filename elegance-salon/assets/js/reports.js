document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector('form[action="reports.php"]');
    const startInput = form.querySelector('input[name="start_date"]');
    const endInput   = form.querySelector('input[name="end_date"]');

    function submitIfValid() {
        if (startInput.value && endInput.value) {
            setTimeout(() => {
                form.submit();
            }, 2000);
        }
    }

    startInput.addEventListener("change", submitIfValid);
    endInput.addEventListener("change", submitIfValid);
});
