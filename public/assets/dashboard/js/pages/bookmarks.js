jQuery(document).ready(function () {
            jQuery('.winHeight').css('height', $(window).height());
        });
const profileBtn = document.getElementById("profileBtn");
        const profileMenu = document.getElementById("profileMenu");

        profileBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            profileMenu.style.display = profileMenu.style.display === "block" ? "none" : "block";
        });

        document.addEventListener("click", function () {
            profileMenu.style.display = "none";
        });
        function toggleProfileDropdown(event) {
            event.stopPropagation();
            document.getElementById("profileDropdown").classList.toggle("show");
        }

        window.addEventListener("click", function () {
            document.getElementById("profileDropdown").classList.remove("show");
        });

        function toggleDropdown(id) {
            let drop = document.getElementById(id);

            document.querySelectorAll(".icon-dropdown").forEach(function (item) {
                if (item.id !== id) {
                    item.style.display = "none";
                }
            });

            drop.style.display = drop.style.display === "block" ? "none" : "block";
        }

        // Close dropdown when clicking outside
        window.addEventListener("click", function (e) {
            if (!e.target.closest(".icon-box")) {
                document.querySelectorAll(".icon-dropdown").forEach(function (item) {
                    item.style.display = "none";
                });
            }
        });

        function toggleProfileMenu(event) {
            event.stopPropagation();

            document.getElementById("profileDropdownMenu").classList.toggle("show");
            document.getElementById("arrowIcon").classList.toggle("rotate");
        }

        // outside click close
        window.addEventListener("click", function () {
            document.getElementById("profileDropdownMenu").classList.remove("show");
            document.getElementById("arrowIcon").classList.remove("rotate");
        });
