$(document).ready(function() {
    initDashboardPage();
});

window.initDashboardPage = function() {
    // --- Counter Animation ---
    $('.counter-value').each(function () {
        var $this = $(this);
        var targetValue = parseFloat($this.text().replace(/,/g, ''));
        if (isNaN(targetValue)) return;

        $this.prop('Counter',0).animate({
            Counter: targetValue
        }, {
            duration: 1000,
            easing: 'swing',
            step: function (now) {
                $this.text(Math.ceil(now).toLocaleString());
            }
        });
    });

    console.log("Investefy: Dashboard initialized.");
};
