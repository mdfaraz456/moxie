var input = document.querySelector("#phone");

		window.intlTelInput(input, {
			initialCountry: "in",  // India default
			separateDialCode: true, // +91 alag show karega
			preferredCountries: ["in", "us", "gb", "ae", "sa"],
			utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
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
