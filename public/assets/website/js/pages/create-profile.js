var input = document.querySelector("#phone");
        window.intlTelInput(input, {
            initialCountry: "in",
            separateDialCode: true,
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

        $(document).ready(function () {
            loadCountries("common_country");
            $("#common_country").on("changed.bs.select", function () {
                let selectedCountry = $(this).val();
                if (selectedCountry) {
                    loadCities(selectedCountry, "common_city");
                }
            });
        });
$(document).ready(function () {
            
            // 1. Logic for MULTI-SELECT Button Click
            $('.profile-select-btn').click(function() {
                
                // Toggle active class (add if missing, remove if present)
                $(this).toggleClass('active');

                // Get target section ID
                var target = $(this).data('target');
                var sectionId = '#section-' + target;

                // Show or Hide the corresponding section based on active state
                if ($(this).hasClass('active')) {
                    $(sectionId).slideDown(); // Show
                } else {
                    $(sectionId).slideUp(); // Hide
                }

                // Update hidden input with all selected values (e.g., "buyer,seller")
                var selectedRoles = [];
                $('.profile-select-btn.active').each(function() {
                    selectedRoles.push($(this).data('target'));
                });
                $('#selectedProfileType').val(selectedRoles.join(','));
            });

            // 2. Logic for Seller Internal Type (Business/Assets/Properties)
            $('#sellerType').change(function () {
                var type = $(this).val();

                // Hide all seller subsections
                $('#businessSection, #assetsSection, #propertiesSection, #antiquesSection').hide();

                // Show selected subsection
                if (type === 'business') $('#businessSection').slideDown();
                if (type === 'assets') $('#assetsSection').slideDown();
                if (type === 'properties') $('#propertiesSection').slideDown();
                if (type === 'antiques') $('#antiquesSection').slideDown();
            });

        });
