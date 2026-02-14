document.addEventListener("DOMContentLoaded", function () {

    const select = document.querySelector(".filter-select");
    if (!select) return;

    const options = select.querySelectorAll(".select-option");
    const hiddenInput = select.querySelector(".select-value");
    const button = select.querySelector(".dd-toggle");

    options.forEach(option => {

        option.addEventListener("click", function (e) {
            e.preventDefault();

            const value = this.dataset.value;
            const name = hiddenInput.name;

            let url = new URL(window.location.href);
            let params = url.searchParams;

            params.set(name, value);
            window.location.search = params.toString();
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
        window.location.href = '../admin/categories.php';
    }
}