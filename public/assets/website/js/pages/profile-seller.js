var input = document.querySelector("#phone");

        window.intlTelInput(input, {
            initialCountry: "in",  // India default
            separateDialCode: true, // +91 alag show karega
            preferredCountries: ["in", "us", "gb", "ae", "sa"],
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
        });
// =================== SHOW/HIDE SECTION ===================
        document.getElementById("sellerType").addEventListener("change", function () {
            let type = this.value;

            document.getElementById("businessSection").style.display = "none";
            document.getElementById("assetsSection").style.display = "none";
            document.getElementById("propertiesSection").style.display = "none";
            document.getElementById("antiquesSection").style.display = "none";

            if (type === "business") document.getElementById("businessSection").style.display = "block";
            if (type === "assets") document.getElementById("assetsSection").style.display = "block";
            if (type === "properties") document.getElementById("propertiesSection").style.display = "block";
            if (type === "antiques") document.getElementById("antiquesSection").style.display = "block";
        });


        // =================== BUSINESS ASSETS INCLUDED ===================
        document.getElementById("assetsIncluded").addEventListener("change", function () {
            if (this.value === "yes") {
                document.getElementById("assetsDetailsBox").style.display = "block";
            } else {
                document.getElementById("assetsDetailsBox").style.display = "none";
            }
        });


        // =================== ASSETS CONDITION USED ===================
        document.getElementById("assetCondition").addEventListener("change", function () {
            if (this.value === "used") {
                document.getElementById("assetAgeBox").style.display = "block";
            } else {
                document.getElementById("assetAgeBox").style.display = "none";
            }
        });


        // =================== PROPERTY SUBTYPE ===================
        const subTypes = {
            Residential: ["Apartment", "Villas", "Builder Floor & Bunglows"],
            Commercial: ["Office", "Retail", "Warehouse", "Hotel & Hospital"],
            Industrial: ["Factory", "Agriculture Land", "Mixed use Development"]
        };

        $(document).ready(function () {

            // Initialize selectpicker
            $('.selectpicker').selectpicker();

            $("#propertyType").on("changed.bs.select", function () {

                let selectedType = $(this).val();
                let subSelect = $("#subPropertyType");

                // Clear old options
                subSelect.empty();

                // Default option
                subSelect.append(`<option value="" disabled selected>Select Sub Type</option>`);

                // Add new options
                if (subTypes[selectedType]) {
                    subTypes[selectedType].forEach(item => {
                        subSelect.append(`<option value="${item}">${item}</option>`);
                    });
                }

                // Refresh selectpicker
                subSelect.selectpicker("refresh");
            });

        });


        // =================== COUNTRY CHANGE EVENTS ===================
        document.getElementById("businessCountry").addEventListener("change", function () {
            loadCities(this.value, "businessCity");
        });

        document.getElementById("assetsCountry").addEventListener("change", function () {
            loadCities(this.value, "assetsCity");
        });

        document.getElementById("propertyCountry").addEventListener("change", function () {
            loadCities(this.value, "propertyCity");
        });

        document.getElementById("antiqueCountry").addEventListener("change", function () {
            loadCities(this.value, "antiqueCity");
        });


        // =================== IMAGE VALIDATION (MIN 1 MAX 5) ===================
        function validateImages(inputId, errorId) {
            let fileInput = document.getElementById(inputId);
            let errorBox = document.getElementById(errorId);

            fileInput.addEventListener("change", function () {
                if (this.files.length < 1 || this.files.length > 5) {
                    errorBox.style.display = "block";
                    this.value = "";
                } else {
                    errorBox.style.display = "none";
                }
            });
        }

        validateImages("businessImages", "businessImgError");
        validateImages("assetsImages", "assetsImgError");
        validateImages("propertyImages", "propertyImgError");
        validateImages("antiqueImages", "antiqueImgError");


        // Load countries on page load
        loadCountries();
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

                $('#' + selectId).selectpicker('refresh');

            } catch (error) {
                console.log("Country API Error:", error);
            }
        }

        async function loadCities(country, citySelectId) {
            try {
                const res = await fetch("https://countriesnow.space/api/v0.1/countries/cities", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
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

                $('#' + citySelectId).selectpicker('refresh');

            } catch (error) {
                console.log("City API Error:", error);
            }
        }

        function setupCountryCity(countryId, cityId) {
            loadCountries(countryId);

            $("#" + countryId).on("changed.bs.select", function () {
                let selectedCountry = $(this).val();
                if (selectedCountry) {
                    loadCities(selectedCountry, cityId);
                }
            });
        }

        $(document).ready(function () {

            // Business
            setupCountryCity("business_country", "business_city");

            // Assets
            setupCountryCity("assets_country", "assets_city");

            // Properties
            setupCountryCity("property_country", "property_city");

            // Antiques
            setupCountryCity("antique_country", "antique_city");

        });

        document.getElementById("currencySelect").addEventListener("change", function () {
            let demandInput = document.getElementById("demandInput");

            if (this.value === "USD") {
                demandInput.placeholder = "Enter Amount in USD";
            } else {
                demandInput.placeholder = "Enter Amount in INR";
            }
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
function loadIndustriesStatic() {
            let industries = [
                "Information Technology",
                "Construction",
                "Healthcare",
                "Hospitality",
                "Education",
                "Retail",
                "Manufacturing",
                "Oil & Gas",
                "Logistics",
                "Banking",
                "Telecom"
            ];

            let selectIds = ["business-industry", "assets-industry", "investor-industry"];

            selectIds.forEach(id => {
                let select = document.getElementById(id);

                if (select) {
                    select.innerHTML = "";

                    industries.forEach(ind => {
                        let option = document.createElement("option");
                        option.value = ind;
                        option.textContent = ind;
                        select.appendChild(option);
                    });
                }
            });

            $('.selectpicker').selectpicker('refresh');
        }

        $(document).ready(function () {
            loadIndustriesStatic();
        });
