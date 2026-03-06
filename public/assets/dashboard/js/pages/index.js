jQuery(document).ready(function () {
    jQuery('.winHeight').css('height', $(window).height());
});

// DELETE PROFILE FUNCTION
document.querySelectorAll(".delete-profile").forEach(btn => {
    btn.addEventListener("click", function () {
        if (confirm("Are you sure you want to delete this profile?")) {
            let profileCard = this.closest(".profile-card");
            profileCard.remove();
        }
    });
});

document.getElementById("addProfileBtn").addEventListener("click", function () {
    let options = document.getElementById("profileOptions");
    if (options) {
        if (options.style.display === "block") {
            options.style.display = "none";
        } else {
            options.style.display = "block";
        }
    }
});
