const input = document.querySelector("#phone");

if (input) {
    window.intlTelInput(input, {
        initialCountry: "in",
        separateDialCode: true,
        preferredCountries: ["in", "us", "gb", "ae", "sa"],
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
    });
}

// Global Cache to prevent repeated API calls
const cityCache = {};
const countryListCache = []; // Store countries once loaded

/**
 * 1. Load Countries into a specific dropdown
 */
async function loadCountries(selectId) {
    const countrySelect = document.getElementById(selectId);
    if (!countrySelect) return;

    // If we already fetched countries once, use that list
    if (countryListCache.length > 0) {
        populateCountryOptions(countrySelect, countryListCache);
        $('#' + selectId).selectpicker('refresh');
        return;
    }

    try {
        const res = await fetch("https://countriesnow.space/api/v0.1/countries/positions");
        const data = await res.json();

        if (!data.error) {
            // Save to cache
            data.data.forEach(item => countryListCache.push(item.name));

            // Populate
            populateCountryOptions(countrySelect, countryListCache);
            
            // Set initial value if exists
            const initial = countrySelect.getAttribute('data-initial-value');
            if (initial) {
                try {
                    $(countrySelect).selectpicker('val', JSON.parse(initial));
                } catch(e) {
                    $(countrySelect).selectpicker('val', initial);
                }
                countrySelect.removeAttribute('data-initial-value');
            }
            
            $('#' + selectId).selectpicker('refresh');
            
            // If it had an initial value, trigger city update immediately
            if (initial) $(countrySelect).trigger('change');
        }
    } catch (error) {
        console.log("Country API Error:", error);
    }
}

// Helper to append options to select
function populateCountryOptions(selectElement, countries) {
    // Keep the "Select Country" placeholder if it exists
    const placeholder = selectElement.querySelector('option[value=""]');
    selectElement.innerHTML = ""; 
    if (placeholder) selectElement.appendChild(placeholder);

    countries.forEach(name => {
        let option = document.createElement("option");
        option.value = name;
        option.textContent = name;
        selectElement.appendChild(option);
    });
}

/**
 * 2. Fetch Cities for a single country (with caching)
 */
async function fetchCities(country) {
    if (!country) return [];
    if (cityCache[country]) return cityCache[country]; // Return from cache

    try {
        const res = await fetch("https://countriesnow.space/api/v0.1/countries/cities", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ country: country })
        });
        const data = await res.json();

        if (!data.error) {
            cityCache[country] = data.data; // Save to cache
            return data.data;
        }
    } catch (error) {
        console.log(`Error fetching cities for ${country}:`, error);
    }
    return [];
}

/**
 * 3. Update the City Dropdown based on selected countries
 */
async function updateCityDropdown(countrySelectId, citySelectId) {
    const selectedCountries = $('#' + countrySelectId).val();
    const citySelect = document.getElementById(citySelectId);
    if (!citySelect) return;

    // Clear current cities
    citySelect.innerHTML = "";

    if (selectedCountries) {
        const countries = Array.isArray(selectedCountries) ? selectedCountries : [selectedCountries];
        
        for (const country of countries) {
            if (!country) continue;
            const cities = await fetchCities(country);

            if (cities.length > 0) {
                // Group cities by Country Name if multi-select
                let parent = citySelect;
                if (Array.isArray(selectedCountries) && selectedCountries.length > 1) {
                    let optgroup = document.createElement("optgroup");
                    optgroup.label = country;
                    citySelect.appendChild(optgroup);
                    parent = optgroup;
                }

                cities.forEach(city => {
                    let option = document.createElement("option");
                    option.value = city;
                    option.textContent = city;
                    parent.appendChild(option);
                });
            }
        }
    }

    // Refresh Bootstrap Select
    const initialCity = citySelect.getAttribute('data-initial-value');
    if (initialCity) {
        try {
            $(citySelect).selectpicker('val', JSON.parse(initialCity));
        } catch(e) {
            $(citySelect).selectpicker('val', initialCity);
        }
        citySelect.removeAttribute('data-initial-value');
    }
    $('#' + citySelectId).selectpicker('refresh');
}

/**
 * 4. MAIN SETUP FUNCTION
 */
function setupCountryCityPair(countryId, cityId) {
    loadCountries(countryId);

    $('#' + countryId).on('change', function () {
        updateCityDropdown(countryId, cityId);
    });
}

// ==========================================
// INITIALIZE ALL PAIRS HERE
// ==========================================
$(document).ready(function () {
    // Country/City Pairs
    setupCountryCityPair("country", "city");
    setupCountryCityPair("googleapis_country", "googleapis_city");

    // Industry & Currency Loaders
    // loadCurrencies(); // Temporarily disabled if not needed, or you can keep it
    loadIndustries();

    // Tag Management
    setupTags();

    // Real-time validation hiding
    $('.selectpicker').on('change', function() {
        $(this).valid(); 
    });
    
    $('#buyer-profile-form input, #buyer-profile-form textarea').on('input change', function() {
        $(this).valid(); // Removes error as you type
    });
    
    // Form Validation & Submission
    $("#buyer-profile-form").validate({
        onkeyup: function(element) { $(element).valid(); },
        onfocusout: function(element) { $(element).valid(); },
        rules: {
            name: "required",
            company_name: "required",
            official_email: {
                required: true,
                email: true
            },
            phone: "required",
            password: {
                required: true,
                minlength: 8
            },
            password_confirmation: {
                required: true,
                equalTo: "#password"
            },
            country: "required",
            current_city: "required",
            "buyer_type[]": "required",
            "preferred_industries[]": "required",
            "interested_in[]": "required",
            budget_from: "required",
            budget_to: "required",
            "preferred_countries[]": "required",
            "preferred_cities[]": "required",
            min_revenue: "required",
            tags: "required"
        },
        messages: {
            name: "Full Name is required.",
            company_name: "Please enter your company name.",
            official_email: {
                required: "Official email is required.",
                email: "Please enter a valid email address."
            },
            phone: "Mobile number is required.",
            password: {
                required: "Please create a password.",
                minlength: "Password must be at least 8 characters long."
            },
            password_confirmation: {
                required: "Please confirm your password.",
                equalTo: "Passwords do not match."
            },
            country: "Please select your current country.",
            current_city: "Please select your current city.",
            "buyer_type[]": "Please select your buyer/investor type.",
            "preferred_industries[]": "Please select at least one industry.",
            "interested_in[]": "Please select what you are interested in.",
            budget_from: "Min budget is required.",
            budget_to: "Max budget is required.",
            "preferred_countries[]": "Select at least one country.",
            "preferred_cities[]": "Select at least one city.",
            min_revenue: "Minimum expected revenue is required.",
            tags: "Please add at least one tag or keyword."
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            // Force Red Color and ensure it's at the bottom
            error.addClass('invalid-feedback text-danger d-block');
            error.css({
                "color": "#dc3545",
                "font-size": "12px",
                "margin-top": "5px",
                "font-weight": "500"
            });
            
            const formGroup = element.closest('.form-group');
            
            if (element.closest('.bootstrap-select').length) {
                element.closest('.bootstrap-select').after(error);
            } else if (element.attr('id') === 'phone') {
                element.parent().after(error);
            } else if (element.attr('name') === 'tags') {
                $('#tag-container').after(error);
            } else if (formGroup.length) {
                // Placing at the end of form-group ensures it's at the VERY bottom
                formGroup.append(error);
            } else {
                element.after(error);
            }
        },
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            const $btn = $('#submit-buyer-profile');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');

            $.ajax({
                url: $(form).attr('action'),
                type: 'POST',
                data: $(form).serialize(),
                success: function (response) {
                    if (response.status === 'success') {
                        Toastify({
                            text: response.message,
                            duration: 3000,
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                        }).showToast();
                        // Optional: redirect to dashboard
                        setTimeout(() => window.location.href = "/dashboard/profile", 2000);
                    }
                    $btn.prop('disabled', false).text('Submit Profile');
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).text('Submit Profile');
                    
                    if (xhr.status === 422 && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        Object.keys(errors).forEach(key => {
                            Toastify({
                                text: errors[key][0],
                                duration: 5000,
                                backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                            }).showToast();
                        });
                    } else {
                        let msg = "An error occurred.";
                        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        
                        Toastify({
                            text: msg,
                            duration: 3000,
                            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                        }).showToast();
                    }
                }
            });
        }
    });
});

async function loadCurrencies() {
    try {
        const response = await fetch("https://open.er-api.com/v6/latest/USD");
        const data = await response.json();
        const select = document.getElementById("currencySelect");
        if (!select) return;

        select.innerHTML = "";
        Object.keys(data.rates).forEach(code => {
            let option = document.createElement("option");
            option.value = code;
            option.textContent = code;
            if (code === "USD") option.selected = true;
            select.appendChild(option);
        });

        $('#currencySelect').selectpicker('refresh');
    } catch (err) {
        console.log("Currency API Error:", err);
    }
}

function loadIndustries() {
    const industries = [
        "IT / Software / Tech", "Retail / E-commerce", "Manufacturing",
        "Healthcare", "Education", "Food & Beverage", "Finance",
        "Real Estate", "Automotive", "Logistics", "Others..."
    ];
    const select = document.getElementById("industrySelect");
    if (!select) return;

    select.innerHTML = "";
    industries.forEach(industry => {
        let option = document.createElement("option");
        option.value = industry;
        option.textContent = industry;
        select.appendChild(option);
    });
    
    // Set initial value
    const initial = select.getAttribute('data-initial-value');
    if (initial) {
        try {
            $(select).selectpicker('val', JSON.parse(initial));
        } catch(e) {}
    }
    
    $('#industrySelect').selectpicker('refresh');
}

function setupTags() {
    const tagInput = document.getElementById('tag-input');
    const tagContainer = document.getElementById('tag-container');
    const hiddenInput = document.getElementById('tags-hidden-input');
    
    if (!tagInput || !tagContainer) return;

    function updateHiddenInput() {
        const tags = [];
        $('.tag-item span').each(function() {
            tags.push($(this).text());
        });
        hiddenInput.value = tags.join(',');
        // Trigger validation if it exists
        $(hiddenInput).valid();
    }

    // Load initial tags
    const initialTags = tagContainer.getAttribute('data-initial-value');
    if (initialTags) {
        const initialTagsArr = initialTags.split(',');
        initialTagsArr.forEach(val => {
            val = val.trim();
            if (val) addTagToDOM(val);
        });
        updateHiddenInput();
    }

    function addTagToDOM(val) {
        const tag = document.createElement('div');
        tag.className = 'tag-item bg-primary text-white p-1 px-2 rounded d-flex align-items-center gap-2';
        tag.style.fontSize = '12px';
        tag.innerHTML = `<span>${val}</span><i class="fa fa-times cursor-pointer remove-tag"></i>`;
        
        tagContainer.insertBefore(tag, tagInput);
        
        tag.querySelector('.remove-tag').addEventListener('click', function() {
            tag.remove();
            updateHiddenInput();
        });
    }

    tagInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const val = this.value.trim();
            if (val) {
                addTagToDOM(val);
                this.value = '';
                updateHiddenInput();
            }
        }
    });
}
