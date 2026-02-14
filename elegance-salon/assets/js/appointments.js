document.addEventListener("DOMContentLoaded", function () {

    const selects = document.querySelectorAll(".filter-select");

    selects.forEach(select => {

        const form = select.closest("form");
        const hiddenInput = select.querySelector(".select-value");
        const options = select.querySelectorAll(".select-option");

        options.forEach(option => {

            option.addEventListener("click", function (e) {
                e.preventDefault();

                hiddenInput.value = this.getAttribute("data-value");

                // small delay taake bootstrap dropdown properly close ho
                setTimeout(() => {
                    form.submit();
                }, 100);

            });

        });

    });

});

// Auto-search logic
document.querySelectorAll('input[name="search"]').forEach(input => {
    input.addEventListener("keydown", e => {
        if(e.key === "Enter") {
            e.preventDefault();
            applySearch(input.value);
        }
    });
    input.addEventListener("change", () => applySearch(input.value));
});

function applySearch(value) {
    let url = new URL(window.location.href);
    let params = url.searchParams;
    if(value.trim() === "") params.delete("search");
    else params.set("search", value);
    window.location.search = params.toString();
}

function cancelForm() {
    if(confirm('Are you sure you want to cancel?')) {
        window.location.href = '../admin/appointments.php';
    }
}
