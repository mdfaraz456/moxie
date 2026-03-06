var input = document.querySelector("#phone");

        window.intlTelInput(input, {
            initialCountry: "in",  // India default
            separateDialCode: true, // +91 alag show karega
            preferredCountries: ["in", "us", "gb", "ae", "sa"],
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
        });
      document.getElementById("incorporationYear").addEventListener("change", function () {
    let val = this.value;
    if (val.includes("-")) { // If a full date was somehow entered
        this.value = new Date(val).getFullYear();
    }
});
const inrRanges = [
            "25 Lakhs - 50 Lakhs",
            "50 Lakhs - Rs. 1 Cr",
            "1 Cr - 5 Cr",
            "Above 5 Cr"
        ];

        const usdRanges = [
            "25K USD - 50K USD",
            "50K USD - 100K USD",
            "100K USD - 500K USD",
            "Above 500K USD"
        ];

        function loadRanges(currency) {
            const rangeSelect = document.getElementById("investmentCapacityRange");
            rangeSelect.innerHTML = `<option selected disabled>Select Range</option>`;

            let ranges = currency === "INR" ? inrRanges : usdRanges;

            ranges.forEach(range => {
                let option = document.createElement("option");
                option.value = range;
                option.textContent = range;
                rangeSelect.appendChild(option);
            });

            $("#investmentCapacityRange").selectpicker("refresh");
        }

        $(document).ready(function () {

            $(".selectpicker").selectpicker();

            // ✅ Default USD
            loadRanges("USD");

            // Currency change event
            $("#currencySelect").on("changed.bs.select", function () {
                let currency = $(this).val();
                loadRanges(currency);
            });

        });
async function loadCountries(selectId) {
        try {
            const res = await fetch("https://countriesnow.space/api/v0.1/countries/positions");
            const data = await res.json();

            const countrySelect = document.getElementById(selectId);
            countrySelect.innerHTML = "";

            data.data.forEach(item => {
                let option = document.createElement("option");
                option.value = item.name;
                option.textContent = item.name;
                countrySelect.appendChild(option);
            });

            $('#' + selectId).selectpicker('refresh');

        } catch (error) {
            console.log("Country API Error:", error);
        }
    }

    async function fetchCities(country) {
        try {
            const res = await fetch("https://countriesnow.space/api/v0.1/countries/cities", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ country: country })
            });

            const data = await res.json();
            return data.data || [];

        } catch (error) {
            console.log("City API Error:", error);
            return [];
        }
    }

    async function loadCities(countrySelectId, citySelectId) {

        let selectedCountries = $('#' + countrySelectId).val() || [];
        const citySelect = document.getElementById(citySelectId);

        citySelect.innerHTML = "";

        for (let country of selectedCountries) {

            let cities = await fetchCities(country);

            if (cities.length > 0) {
                let optgroup = document.createElement("optgroup");
                optgroup.label = country;

                cities.forEach(city => {
                    let option = document.createElement("option");
                    option.value = city;
                    option.textContent = city;
                    optgroup.appendChild(option);
                });

                citySelect.appendChild(optgroup);
            }
        }

        $('#' + citySelectId).selectpicker('destroy');
        $('#' + citySelectId).selectpicker();
    }

    $(document).ready(function () {

        // Load Countries for both dropdown sets
        loadCountries("country");
        loadCountries("googleapis_country");

        // Change Event for first set
        $("#country").on("change", function () {
            loadCities("country", "city");
        });

        // Change Event for second set
        $("#googleapis_country").on("change", function () {
            loadCities("googleapis_country", "googleapis_city");
        });

    });
// Yeh script ab multiple tags fields ko handle karega
        document.addEventListener('DOMContentLoaded', () => {

            // Saare tags containers ko pakdo
            document.querySelectorAll('.tags-container').forEach(container => {

                const input = container.querySelector('.tags-input');
                const hiddenInput = container.closest('.form-group').querySelector('.tags-hidden-input');
                const errorMsg = container.closest('.form-group').querySelector('.tags-error');

                let tags = [];

                function renderTags() {
                    // Purane tags remove karo (input ko chhod ke)
                    const inputElement = input;
                    container.innerHTML = '';
                    container.appendChild(inputElement);

                    tags.forEach((tag, index) => {
                        const tagEl = document.createElement('div');
                        tagEl.className = 'tag';
                        tagEl.innerHTML = `
                    ${tag}
                    <button type="button" class="remove" data-index="${index}">×</button>
                `;
                        container.insertBefore(tagEl, inputElement);
                    });

                    // Hidden field update
                    hiddenInput.value = tags.join(',');

                    // Error show/hide (agar required hai to check kar sakte ho)
                    if (errorMsg && tags.length === 0 && container.hasAttribute('data-required')) {
                        errorMsg.style.display = 'block';
                    } else if (errorMsg) {
                        errorMsg.style.display = 'none';
                    }
                }

                function addTag(value) {
                    const trimmed = value.trim();
                    if (!trimmed) return;
                    if (tags.includes(trimmed)) return;

                    // Optional: max limit
                    if (tags.length >= 12) {
                        alert('Maximum 12 tags allowed');
                        return;
                    }

                    tags.push(trimmed);
                    input.value = '';
                    renderTags();
                }

                // Events
                input.addEventListener('keydown', e => {
                    if (e.key === 'Enter' || e.key === ',') {
                        e.preventDefault();
                        addTag(input.value);
                    }

                    // Backspace se last tag remove
                    if (e.key === 'Backspace' && input.value === '' && tags.length > 0) {
                        tags.pop();
                        renderTags();
                    }
                });

                container.addEventListener('click', e => {
                    if (e.target.classList.contains('remove')) {
                        const index = parseInt(e.target.dataset.index);
                        tags.splice(index, 1);
                        renderTags();
                    }
                });

                // Container pe click karne se input focus
                container.addEventListener('click', () => input.focus());
            });
        });
