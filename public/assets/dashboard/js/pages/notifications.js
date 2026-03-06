jQuery(document).ready(function () {
    jQuery('.winHeight').css('height', $(window).height());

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

async function loadCountries() {
    try {
        const res = await fetch("https://countriesnow.space/api/v0.1/countries/positions");
        const data = await res.json();

        const countrySelect = document.getElementById("country");
        if (!countrySelect) return;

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
        if (!citySelect) return;
        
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
