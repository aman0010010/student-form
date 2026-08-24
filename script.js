// Registration Form Validation

const registrationForm =
    document.getElementById("registrationForm");


if (registrationForm) {

    registrationForm.addEventListener(
        "submit",
        function (event) {

            let valid = true;


            const name =
                document.getElementById("full_name").value.trim();

            const email =
                document.getElementById("email").value.trim();

            const phone =
                document.getElementById("phone").value.trim();


            document.getElementById("nameError").textContent = "";
            document.getElementById("emailError").textContent = "";
            document.getElementById("phoneError").textContent = "";


            if (name.length < 3) {

                document.getElementById("nameError").textContent =
                    "Name must contain at least 3 characters.";

                valid = false;
            }


            const emailPattern =
                /^[^\s@]+@[^\s@]+\.[^\s@]+$/;


            if (!emailPattern.test(email)) {

                document.getElementById("emailError").textContent =
                    "Please enter a valid email.";

                valid = false;
            }


            const phonePattern =
                /^[0-9]{10}$/;


            if (!phonePattern.test(phone)) {

                document.getElementById("phoneError").textContent =
                    "Phone number must contain 10 digits.";

                valid = false;
            }


            if (!valid) {

                event.preventDefault();

            }

        }
    );

}


// Student Search

const searchInput =
    document.getElementById("studentSearch");


if (searchInput) {

    searchInput.addEventListener(
        "keyup",
        function () {

            const searchValue =
                this.value.toLowerCase();

            const rows =
                document.querySelectorAll("#studentTable tbody tr");


            rows.forEach(function (row) {

                const rowText =
                    row.textContent.toLowerCase();

                if (rowText.includes(searchValue)) {

                    row.style.display = "";

                } else {

                    row.style.display = "none";

                }

            });

        }
    );

}


// Delete Confirmation

const deleteButtons =
    document.querySelectorAll(".delete-btn");


deleteButtons.forEach(function (button) {

    button.addEventListener(
        "click",
        function (event) {

            const confirmed =
                confirm(
                    "Are you sure you want to delete this student?"
                );


            if (!confirmed) {

                event.preventDefault();

            }

        }
    );

});