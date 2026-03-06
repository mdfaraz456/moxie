document.getElementById('locationSearch').addEventListener('input', function(e) {
    const filter = e.target.value.toLowerCase();
    const items = document.querySelectorAll('#locationsAccordion .form-check');
    
    items.forEach(item => {
      const text = item.textContent.toLowerCase();
      item.style.display = text.includes(filter) ? '' : 'none';
    });
  });
const btnBusinesses = document.getElementById("btnBusinesses");
  const btnInvestors = document.getElementById("btnInvestors");

  const businessFilters = document.getElementById("businessFilters");
  const investorFilters = document.getElementById("investorFilters");

  btnBusinesses.addEventListener("click", () => {
    btnBusinesses.classList.add("active");
    btnInvestors.classList.remove("active");

    businessFilters.classList.remove("d-none");
    investorFilters.classList.add("d-none");
  });

  btnInvestors.addEventListener("click", () => {
    btnInvestors.classList.add("active");
    btnBusinesses.classList.remove("active");

    investorFilters.classList.remove("d-none");
    businessFilters.classList.add("d-none");
  });
   const filterBtn = document.getElementById("mobileFilterBtn");
  const sidebar = document.getElementById("filterSidebar");

  filterBtn.addEventListener("click", () => {
    sidebar.classList.toggle("active");
  });
  // Sidebar ke buttons ko page change karne ke liye
document.addEventListener('DOMContentLoaded', function () {

  const buttons = document.querySelectorAll('.btn-group button');

  buttons.forEach(btn => {
    btn.addEventListener('click', function () {

      // Active class toggle
      buttons.forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      // Page change
      const targetPage = this.getAttribute('data-page');
      if (targetPage) {
        window.location.href = targetPage;
      }
    });
  });

});
document.addEventListener("DOMContentLoaded", function () {

  const btnBusinesses = document.getElementById("btnBusinesses");
  const btnInvestors = document.getElementById("btnInvestors");

  const businessFilters = document.getElementById("businessFilters");
  const investorFilters = document.getElementById("investorFilters");

  if (btnBusinesses && btnInvestors) {
    btnBusinesses.addEventListener("click", () => {
      btnBusinesses.classList.add("active");
      btnInvestors.classList.remove("active");

      if (businessFilters) businessFilters.classList.remove("d-none");
      if (investorFilters) investorFilters.classList.add("d-none");
    });

    btnInvestors.addEventListener("click", () => {
      btnInvestors.classList.add("active");
      btnBusinesses.classList.remove("active");

      if (investorFilters) investorFilters.classList.remove("d-none");
      if (businessFilters) businessFilters.classList.add("d-none");
    });
  }

  const filterBtn = document.getElementById("mobileFilterBtn");
  const sidebar = document.getElementById("filterSidebar");
  const closeSidebarBtn = document.getElementById("closeSidebarBtn");

  // Overlay create
  const overlay = document.createElement("div");
  overlay.className = "filter-overlay";
  document.body.appendChild(overlay);

  if (filterBtn && sidebar) {
    filterBtn.addEventListener("click", () => {
      sidebar.classList.add("active");
      overlay.classList.add("active");
    });
  }

  // Close button click
  if (closeSidebarBtn) {
    closeSidebarBtn.addEventListener("click", () => {
      sidebar.classList.remove("active");
      overlay.classList.remove("active");
    });
  }

  // Overlay click close
  overlay.addEventListener("click", () => {
    sidebar.classList.remove("active");
    overlay.classList.remove("active");
  });

  // Page redirect buttons
  const buttons = document.querySelectorAll(".btn-group button");

  buttons.forEach(btn => {
    btn.addEventListener("click", function () {
      buttons.forEach(b => b.classList.remove("active"));
      this.classList.add("active");

      const targetPage = this.getAttribute("data-page");
      if (targetPage) {
        window.location.href = targetPage;
      }
    });
  });

});
