document.addEventListener("DOMContentLoaded", function () {
    // Attach submit handler to ALL forms with class .ajax-form
    document.querySelectorAll(".ajax-form").forEach(form => {

        form.addEventListener("submit", function (e) {
            e.preventDefault();

            // Clear previous errors and highlights
            form.querySelectorAll(".input-error-highlight").forEach(el => el.classList.remove("input-error-highlight"));
            form.querySelectorAll(".field-error-msg").forEach(el => el.remove());

            const url = this.getAttribute("data-url");
            const resultBoxId = this.getAttribute("data-result");
            const resultBox = document.getElementById(resultBoxId);

            // Get fields
            const nameInput = form.querySelector('input[name="name"]');
            const phoneInput = form.querySelector('input[name="phone"]');

            let hasErrors = false;

            // Helper to show field error
            function showError(inputEl, message) {
                if (!inputEl) return;
                inputEl.classList.add("input-error-highlight");

                const errorDiv = document.createElement("div");
                errorDiv.className = "field-error-msg";
                errorDiv.innerHTML = `<i class="bi bi-exclamation-circle-fill"></i> ${message}`;

                // Find the wrapper (either .field-wrap, .form-group, or parent)
                const wrapper = inputEl.closest(".field-wrap") || inputEl.closest(".form-group") || inputEl.parentElement;

                // Force wrap if wrapper is a flex container
                const computedStyle = window.getComputedStyle(wrapper);
                if (computedStyle.display === "flex") {
                    wrapper.style.flexWrap = "wrap";
                }

                // Append inside the wrapper
                wrapper.appendChild(errorDiv);
            }

            // Validate Name
            if (nameInput) {
                const val = nameInput.value.trim();
                if (!val) {
                    showError(nameInput, "The Name field is required.");
                    hasErrors = true;
                }
            }

            // Validate Phone
            if (phoneInput) {
                const val = phoneInput.value.trim();
                if (!val) {
                    showError(phoneInput, "The Mobile field is required.");
                    hasErrors = true;
                } else if (!/^\d+$/.test(val)) {
                    showError(phoneInput, "The Mobile field must contain only numbers.");
                    hasErrors = true;
                } else if (val.length !== 10) {
                    showError(phoneInput, "The Mobile field must be exactly 10 digits.");
                    hasErrors = true;
                }
            }

            if (hasErrors) {
                if (resultBox) {
                    resultBox.innerHTML = ""; // Clear loader/previous messages
                }
                return; // Stop form submission
            }

            const formData = new FormData(this);

            // Show loader
            if (resultBox) {
                resultBox.innerHTML = "<p class='form-msg form-msg--wait'>Please wait...</p>";
            }

            fetch(url, {
                method: "POST",
                body: formData
            })
                .then(res => res.text())
                .then(data => {

                    if (data.trim() === "1") {
                        data = `
                        <div class='alert alert-success mt-3'>
                        <p class='form-msg form-msg--ok'>Thank you! Your request has been submitted successfully.</p>
                        </div>
                    `;
                        form.reset();
                        gtag_report_conversion();
                    }

                    if (resultBox) {
                        resultBox.innerHTML = data;
                        setTimeout(() => resultBox.innerHTML = "", 8000);
                    }
                })
                .catch(err => {
                    if (resultBox) {
                        resultBox.innerHTML = "<p class='form-msg form-msg--error'>Something went wrong!</p>";
                    }
                });

        });

    });

});
