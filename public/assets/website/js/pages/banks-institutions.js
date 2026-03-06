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
