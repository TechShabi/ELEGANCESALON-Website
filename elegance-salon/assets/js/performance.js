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



