document.querySelectorAll('.toggle-stylists').forEach(btn => {
  btn.addEventListener('click', () => {
    const wrapper = btn.closest('.services-card')
                       .querySelector('.stylists-wrapper');
    wrapper.classList.toggle('d-none');
    btn.innerText = wrapper.classList.contains('d-none')
      ? 'View Stylists'
      : 'Hide Stylists';
  });
});

document.querySelectorAll('.code-box').forEach((box, i, arr) => {
  box.addEventListener('input', () => {
    if (box.value && arr[i+1]) arr[i+1].focus();
  });
  box.addEventListener('keydown', (e) => {
    if(e.key === "Backspace") {
        box.value = "";
        arr[i-1].focus();
    }
  })
});

document.addEventListener("DOMContentLoaded", function () {

    // === Dropdown logic ===
    document.querySelectorAll(".custom-select").forEach(wrapper => {
        const button = wrapper.querySelector(".dd-toggle");
        const hiddenInput = wrapper.querySelector(".select-value");
        const options = wrapper.querySelectorAll(".select-option");

        options.forEach(option => {
            option.addEventListener("click", function(e) {
                e.preventDefault();

                let text = option.textContent.trim();
                let value = option.dataset.value;

                button.textContent = text;
                hiddenInput.value = value;

                // Remove active from all options, add to clicked
                options.forEach(opt => opt.classList.remove('active'));
                option.classList.add('active');
            });
        });
    });

    // === Date onchange redirect ===
    document.querySelectorAll('[name="appointment_date"]').forEach(input => {
        input.addEventListener('change', function () {
            let form = input.closest('form');
            let service = form.querySelector('[name="service_id"]')?.value || '';
            let time    = form.querySelector('[name="appointment_time"]')?.value || '';
            let appointmentId = form.querySelector('[name="id"]')?.value || '';

            let currentPage = window.location.pathname.split("/").pop();

            window.location.href =
                `${currentPage}?${appointmentId ? 'id=' + appointmentId + '&' : ''}service_id=${service}&date=${input.value}&time=${time}`;
        });
    });

});



setTimeout(() => {
  const alert = bootstrap.Alert.getOrCreateInstance('#flashMessage');
  alert.close();
}, 3000);


const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add("show");
    } else {
      entry.target.classList.remove("show"); // 👈 ye important hai
    }
  });
}, { threshold: 0.2 });

document.querySelectorAll(".scroll-animate").forEach((el, index) => {
  el.style.transitionDelay = `${index * 0.1}s`;
  observer.observe(el);
});

