var input = document.querySelector("#phone");

        window.intlTelInput(input, {
            initialCountry: "in",  // India default
            separateDialCode: true, // +91 alag show karega
            preferredCountries: ["in", "us", "gb", "ae", "sa"],
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
        });
async function loadCountries(selectId) {
            try {
                const res = await fetch("https://countriesnow.space/api/v0.1/countries/positions");
                const data = await res.json();

                const countrySelect = document.getElementById(selectId);
                countrySelect.innerHTML = `<option value="">Select Country</option>`;

                data.data.forEach(item => {
                    let option = document.createElement("option");
                    option.value = item.name;
                    option.textContent = item.name;
                    countrySelect.appendChild(option);
                });

                // refresh bootstrap select
                $('#' + selectId).selectpicker('refresh');

            } catch (error) {
                console.log("Country API Error:", error);
            }
        }

        async function loadCities(country, citySelectId) {
            try {
                const res = await fetch("https://countriesnow.space/api/v0.1/countries/cities", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ country: country })
                });

                const data = await res.json();

                const citySelect = document.getElementById(citySelectId);
                citySelect.innerHTML = `<option value="">Select City</option>`;

                data.data.forEach(city => {
                    let option = document.createElement("option");
                    option.value = city;
                    option.textContent = city;
                    citySelect.appendChild(option);
                });

                // refresh bootstrap select
                $('#' + citySelectId).selectpicker('refresh');

            } catch (error) {
                console.log("City API Error:", error);
            }
        }

        $(document).ready(function () {

            // ✅ First Dropdown
            loadCountries("country");

            $("#country").on("changed.bs.select", function () {
                let selectedCountry = $(this).val();
                if (selectedCountry) {
                    loadCities(selectedCountry, "city");
                }
            });

            // ✅ Second Dropdown (googleapis)
            loadCountries("googleapis_country");

            $("#googleapis_country").on("changed.bs.select", function () {
                let selectedCountry = $(this).val();
                if (selectedCountry) {
                    loadCities(selectedCountry, "googleapis_city");
                }
            });

        });
