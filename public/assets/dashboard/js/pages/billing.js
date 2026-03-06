jQuery(document).ready(function(){
	jQuery('.winHeight').css('height', $(window).height());
 });
async function loadCountries() {
            try {
                const res = await fetch("https://countriesnow.space/api/v0.1/countries/positions");
                const data = await res.json();

                const countrySelect = document.getElementById("country");
                countrySelect.innerHTML = `<option value="">Select Country</option>`;

                data.data.forEach(item => {
                    let option = document.createElement("option");
                    option.value = item.name;
                    option.textContent = item.name;
                    countrySelect.appendChild(option);
                });

                // refresh bootstrap select
                $('#country').selectpicker('refresh');

            } catch (error) {
                console.log("Country API Error:", error);
            }
        }

        async function loadCities(country) {
            try {
                const res = await fetch("https://countriesnow.space/api/v0.1/countries/cities", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ country: country })
                });

                const data = await res.json();

                const citySelect = document.getElementById("city");
                citySelect.innerHTML = `<option value="">Select City</option>`;

                data.data.forEach(city => {
                    let option = document.createElement("option");
                    option.value = city;
                    option.textContent = city;
                    citySelect.appendChild(option);
                });

                // refresh bootstrap select
                $('#city').selectpicker('refresh');

            } catch (error) {
                console.log("City API Error:", error);
            }
        }

        $(document).ready(function () {

            // load countries on page load
            loadCountries();

            // when country change
            $("#country").on("changed.bs.select", function () {
                let selectedCountry = $(this).val();

                if (selectedCountry) {
                    loadCities(selectedCountry);
                }
            });

        });
const profileBtn = document.getElementById("profileBtn");
		const profileMenu = document.getElementById("profileMenu");

		profileBtn.addEventListener("click", function (e) {
			e.stopPropagation();
			profileMenu.style.display = profileMenu.style.display === "block" ? "none" : "block";
		});

		document.addEventListener("click", function () {
			profileMenu.style.display = "none";
		});
		function toggleProfileDropdown(event) {
			event.stopPropagation();
			document.getElementById("profileDropdown").classList.toggle("show");
		}

		window.addEventListener("click", function () {
			document.getElementById("profileDropdown").classList.remove("show");
		});

		function toggleDropdown(id) {
			let drop = document.getElementById(id);

			document.querySelectorAll(".icon-dropdown").forEach(function (item) {
				if (item.id !== id) {
					item.style.display = "none";
				}
			});

			drop.style.display = drop.style.display === "block" ? "none" : "block";
		}

		// Close dropdown when clicking outside
		window.addEventListener("click", function (e) {
			if (!e.target.closest(".icon-box")) {
				document.querySelectorAll(".icon-dropdown").forEach(function (item) {
					item.style.display = "none";
				});
			}
		});

		function toggleProfileMenu(event) {
			event.stopPropagation();

			document.getElementById("profileDropdownMenu").classList.toggle("show");
			document.getElementById("arrowIcon").classList.toggle("rotate");
		}

		// outside click close
		window.addEventListener("click", function () {
			document.getElementById("profileDropdownMenu").classList.remove("show");
			document.getElementById("arrowIcon").classList.remove("rotate");
		});
