// admin/assets/admin.js — small helpers for the dashboard

// 1. Ask "Are you sure?" before Confirm / Cancel / Delete
document.querySelectorAll("form[data-confirm]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
        if (!confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

// 2. Hide the green/red message after 4 seconds
const flashBox = document.querySelector(".flash");
if (flashBox) {
    setTimeout(function () { flashBox.classList.add("hide"); }, 4000);
}

// 3. Stop the "To" date being earlier than the "From" date
const fromInput = document.getElementById("from");
const toInput = document.getElementById("to");
if (fromInput && toInput) {
    fromInput.addEventListener("change", function () { toInput.min = fromInput.value; });
}