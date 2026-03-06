document.querySelectorAll('.faq-menu .list-group-item').forEach(item => {
            item.addEventListener('click', function () {

                // Remove active class
                document.querySelectorAll('.faq-menu .list-group-item')
                    .forEach(i => i.classList.remove('active'));

                // Hide all FAQs
                document.querySelectorAll('.faq-category')
                    .forEach(cat => cat.classList.add('d-none'));

                // Activate selected
                this.classList.add('active');
                document.getElementById(this.dataset.category).classList.remove('d-none');
            });
        });
