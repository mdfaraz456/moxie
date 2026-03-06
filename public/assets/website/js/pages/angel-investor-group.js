var input = document.querySelector("#phone");

        window.intlTelInput(input, {
            initialCountry: "in",  // India default
            separateDialCode: true, // +91 alag show karega
            preferredCountries: ["in", "us", "gb", "ae", "sa"],
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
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
