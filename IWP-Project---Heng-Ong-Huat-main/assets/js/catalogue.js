/**
 * Catalogue page - filter and render packages (external JS for maintainability)
 */
(function () {
    var PRODUCT_DETAILS_BASE = window.PRODUCT_DETAILS_BASE || '';
    var packageData = window.CATALOGUE_PACKAGE_DATA || [];
    var container = document.getElementById('package-container');
    var searchInput = document.getElementById('searchInput');
    var cultureFilter = document.getElementById('CulturalTradition');
    var venueFilter = document.getElementById('VenueType');
    var priceFilter = document.getElementById('PriceRange');
    var guestFilter = document.getElementById('GuestCount');
    var resetBtn = document.getElementById('resetBtn');

    if (!container) return;

    function filterPackages() {
        var searchTerm = (searchInput ? searchInput.value : '').toLowerCase();
        var c = cultureFilter ? cultureFilter.value : 'all';
        var v = venueFilter ? venueFilter.value : 'all';
        var p = priceFilter ? priceFilter.value : 'all';
        var g = guestFilter ? guestFilter.value : 'all';
        var filtered = packageData.filter(function (pkg) {
            var search = (pkg.title + ' ' + (pkg.search_tags || '')).toLowerCase();
            return (!searchTerm || search.indexOf(searchTerm) !== -1)
                && (c === 'all' || pkg.culture === c)
                && (v === 'all' || pkg.venue === v)
                && (p === 'all' || (pkg.price || 0) <= parseInt(p, 10))
                && (g === 'all' || pkg.guest_size === g);
        });
        render(filtered);
    }

    function render(data) {
        if (!data.length) {
            container.innerHTML = '<p class="catalogue-empty">No packages match.</p>';
            return;
        }
        container.innerHTML = data.map(function (p) {
            var features = (p.features || []).map(function (f) {
                return '<p class="feature-item">' + f + '</p>';
            }).join('');
            return '<div class="package">' +
                '<div class="package-image-container"><img src="' + p.image + '" alt="' + (p.title || '') + '" class="package-img"></div>' +
                '<div class="package-content">' +
                '<h2 class="heading">' + (p.title || '') + '</h2>' +
                '<div class="feature-list">' + features + '</div>' +
                '<p class="price">RM ' + Number(p.price).toLocaleString() + '</p>' +
                '<a href="' + PRODUCT_DETAILS_BASE + '?id=' + encodeURIComponent(p.id) + '" class="button-details">View Details</a>' +
                '</div></div>';
        }).join('');
    }

    if (cultureFilter) cultureFilter.addEventListener('change', filterPackages);
    if (venueFilter) venueFilter.addEventListener('change', filterPackages);
    if (priceFilter) priceFilter.addEventListener('change', filterPackages);
    if (guestFilter) guestFilter.addEventListener('change', filterPackages);
    if (searchInput) searchInput.addEventListener('input', filterPackages);
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (cultureFilter) cultureFilter.value = 'all';
            if (venueFilter) venueFilter.value = 'all';
            if (priceFilter) priceFilter.value = 'all';
            if (guestFilter) guestFilter.value = 'all';
            filterPackages();
        });
    }

    filterPackages();
})();
