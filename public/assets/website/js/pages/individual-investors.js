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
async function detectCurrency() {
            try {
                const response = await fetch("https://ipwho.is/");
                const data = await response.json();

                let currency = "USD";

                if (data && data.country_code === "IN") {
                    currency = "INR";
                }

                // set value
                $("#investmentCurrency").selectpicker("val", currency);
                $("#investmentCurrency").selectpicker("refresh");

            } catch (error) {
                console.log("Currency detect error:", error);

                // fallback default USD
                $("#investmentCurrency").selectpicker("val", "USD");
                $("#investmentCurrency").selectpicker("refresh");
            }
        }

        $(document).ready(function () {
            $("#investmentCurrency").selectpicker();
            detectCurrency();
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
document.addEventListener('DOMContentLoaded', () => {
            const fileInput = document.getElementById('propertyImages');
            const previewContainer = document.getElementById('imagePreview');
            const errorMsg = document.getElementById('propertyImgError');

            let selectedFiles = [];

            fileInput.addEventListener('change', () => {
                const newFiles = Array.from(fileInput.files);

                // Max limit check
                if (selectedFiles.length + newFiles.length > 5) {
                    errorMsg.textContent = "You can upload maximum 5 images only.";
                    errorMsg.style.display = 'block';
                    fileInput.value = '';
                    return;
                }

                errorMsg.style.display = 'none';

                // Add new files
                selectedFiles = [...selectedFiles, ...newFiles];

                renderPreviews();
                fileInput.value = ''; // reset input
            });

            function renderPreviews() {
                previewContainer.innerHTML = '';

                selectedFiles.forEach((file, index) => {
                    const reader = new FileReader();

                    reader.onload = (e) => {
                        const item = document.createElement('div');
                        item.className = 'preview-item';

                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = file.name;

                        const removeBtn = document.createElement('button');
                        removeBtn.className = 'remove-btn';
                        removeBtn.innerHTML = '&times;';
                        removeBtn.type = 'button';
                        removeBtn.title = 'Remove this image';
                        removeBtn.onclick = () => {
                            selectedFiles.splice(index, 1);
                            renderPreviews();
                            updateErrorState();
                        };

                        item.appendChild(img);
                        item.appendChild(removeBtn);
                        previewContainer.appendChild(item);
                    };

                    reader.readAsDataURL(file);
                });

                updateErrorState();
            }

            function updateErrorState() {
                if (selectedFiles.length === 0) {
                    errorMsg.style.display = 'none';
                } else if (selectedFiles.length < 1) {
                    errorMsg.style.display = 'block';
                } else {
                    errorMsg.style.display = 'none';
                }
            }


        });
