var validatorSettings;
var profileClockInterval = null;
var backups = [], recycled = [];
var searchMatches = [];
var currentMatchIndex = -1;

$(document).ready(function() {
    initProfilePage();
});

window.initProfilePage = function() {
    // --- 1. CONFIG & HELPERS ---
    validatorSettings = {
        errorElement: 'label',
        errorClass: 'error',
        validClass: 'valid',
        highlight: (el, ec, vc) => { $(el).addClass(ec).removeClass(vc); $(el).closest('.input-group').addClass('is-invalid'); },
        unhighlight: (el, ec, vc) => { $(el).removeClass(ec).addClass(vc); $(el).closest('.input-group').removeClass('is-invalid'); },
        errorPlacement: (error, element) => {
            let container = element.closest('.mb-3').find('.validation-message');
            container.empty(); error.appendTo(container);
        }
    };

    window.formatBytes = function(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024, sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    };

    // --- 2. CLOCK & STATS ---
    if (profileClockInterval) clearInterval(profileClockInterval);
    profileClockInterval = setInterval(() => {
        const now = new Date();
        $('#clock-time').text(now.toLocaleTimeString());
        $('#clock-date').text(now.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }));
    }, 1000);

    window.loadBackupStats();
    if($('#databaseTab').length && $('#databaseTab').hasClass('active')) window.loadDB(); 

    // --- 3. FORMS ---
    $('.toggle-password-button').off('click').on('click', function() {
        let input = $(this).siblings('input');
        let icon = $(this).find('i');
        let isPass = input.attr('type') === "password";
        input.attr('type', isPass ? "text" : "password");
        icon.toggleClass('fa-eye-slash fa-eye');
    });

    $('#profile-details-form').validate({
        ...validatorSettings,
        rules: { full_name: { required: true, minlength: 3 }, username: { required: true, minlength: 3 }, email: { required: true, email: true }, phone: { required: true, digits: true, minlength: 10 } },
        submitHandler: function(form) { window.submitProfileForm(form); }
    });

    $('#password-form').validate({
        ...validatorSettings,
        rules: { current_password: "required", new_password: { required: true, minlength: 5 }, new_password_confirmation: { required: true, equalTo: "#new_password" } },
        submitHandler: function(form) { window.submitPasswordForm(form); }
    });

    $('#image-upload-input').off('change').on('change', window.handleImageUpload);

    // --- 4. DB EVENTS ---
    $('#db-search, #db-sort-by').off('keyup change').on('keyup change', window.applyFilters);
    $('#db-refresh-btn').off('click').on('click', window.loadDB);
    $('#select-all-backups').off('change').on('change', function() { $('#backups-tbody .row-checkbox').prop('checked', this.checked).trigger('change'); });
    $('#select-all-recycled').off('change').on('change', function() { $('#recycled-tbody .row-checkbox').prop('checked', this.checked).trigger('change'); });
    $(document).off('change', '.row-checkbox').on('change', '.row-checkbox', window.updateBulkUI);

    // DB Action Listeners
    $(document).off('click', '.delete-btn').on('click', '.delete-btn', function() { window.performAction('move_to_recycle_bin', [$(this).data('f')], 'backup'); });
    $(document).off('click', '.restore-btn').on('click', '.restore-btn', function() { window.performAction('restore_from_recycle_bin', [$(this).data('f')], 'recycle'); });
    $('#bulk-delete-btn').off('click').on('click', () => window.performAction('move_to_recycle_bin', window.getChecked('#backups-tbody'), 'backup'));
    $('#bulk-restore-btn').off('click').on('click', () => window.performAction('restore_from_recycle_bin', window.getChecked('#recycled-tbody'), 'recycle'));

    $(document).off('click', '.perm-delete-btn').on('click', '.perm-delete-btn', function() {
        window.deleteTarget = [$(this).data('f')]; window.showDeleteModal(window.deleteTarget);
    });
    $('#bulk-perm-delete-btn').off('click').on('click', () => {
        window.deleteTarget = window.getChecked('#recycled-tbody');
        if(window.deleteTarget.length) window.showDeleteModal(window.deleteTarget);
    });
    $('#confirmDeleteBtnDb').off('click').on('click', () => {
        let isPerm = $('#permanentDeleteCheck').is(':checked');
        window.performAction(isPerm ? 'delete_permanently' : 'move_to_recycle_bin', window.deleteTarget, 'recycle');
    });

    $('#create-backup-btn').off('click').on('click', window.createBackupAction);

    // SQL Viewer listeners
    $(document).off('click', '.view-btn').on('click', '.view-btn', window.handleViewSql);
    $('#btn-search-sql').off('click').on('click', window.executeSearch);
    $('#btn-next-match').off('click').on('click', () => window.navigateMatch(1));
    $('#btn-prev-match').off('click').on('click', () => window.navigateMatch(-1));
    $('#btn-copy-sql').off('click').on('click', () => { navigator.clipboard.writeText($('#sql-content-area').text()).then(() => toastr.success('Code copied!')); });
};

// --- PROFILE ACTIONS ---
window.submitProfileForm = function(form) {
    let btn = $(form).find('button[type="submit"]');
    btn.prop('disabled', true).html('<i class="las la-spinner fa-spin"></i> Updating...');
    $.post(routes.profileUpdate, $(form).serialize() + '&_token=' + csrfToken, res => {
        res.success ? toastr.success(res.message) : toastr.error(res.message);
        if(res.success) {
            $('#display-username, .header-username').text($('input[name="full_name"]').val());
            $('#display-email').text($('input[name="email"]').val());
            $('#display-phone').text($('input[name="phone"]').val());
        }
    }, 'json').always(() => btn.prop('disabled', false).text('Update Profile'));
};

window.submitPasswordForm = function(form) {
    let btn = $(form).find('button[type="submit"]');
    btn.prop('disabled', true).html('<i class="las la-spinner fa-spin"></i> Changing...');
    $.post(routes.passwordUpdate, $(form).serialize() + '&_token=' + csrfToken, res => {
        res.success ? toastr.success(res.message) : toastr.error(res.message);
        if(res.success) $(form)[0].reset();
    }, 'json').always(() => btn.prop('disabled', false).text('Change Password'));
};

window.handleImageUpload = function() {
    let formData = new FormData($('#profile-image-form')[0]);
    formData.append('_token', csrfToken);
    toastr.info('Uploading image...');
    $.ajax({
        url: routes.imageUpdate, type: 'POST', data: formData, contentType: false, processData: false,
        success: res => {
            if(res.success) {
                toastr.success(res.message);
                $('.header-profile-image').attr('src', '/storage/' + res.newData.image);
            } else toastr.error(res.message);
        }
    });
};

// --- DB ACTIONS ---
window.loadBackupStats = function() {
    $.get(routes.dbList, res => {
        if(res.success && res.backups.length > 0) {
            let latest = res.backups.sort((a,b) => b.modified - a.modified)[0];
            $('#last-backup-ago').text(new Date(latest.modified * 1000).toLocaleString());
        } else $('#last-backup-ago').text('Never');
    }).fail(() => $('#last-backup-ago').text('Error'));
};

window.loadDB = function() {
    $('#backups-tbody, #recycled-tbody').html('<tr><td colspan="5" class="text-center"><div class="spinner-border spinner-border-sm text-primary"></div> Loading...</td></tr>');
    $.get(routes.dbList, res => {
        if(res.success) {
            backups = res.backups; recycled = res.recycled;
            window.applyFilters();
            $('#backup-count-badge').text(backups.length); $('#recycled-count-badge').text(recycled.length);
            window.updateBulkUI();
        }
    });
    $.get(routes.dbStats, res => { if(res.success) window.renderChart(res.stats); });
};

window.applyFilters = function() {
    let search = $('#db-search').val().toLowerCase();
    let sort = $('#db-sort-by').val();
    let filterSort = (data) => {
        let filtered = data.filter(f => f.name.toLowerCase().includes(search));
        filtered.sort((a, b) => {
            if (sort === 'size_desc') return b.size - a.size;
            if (sort === 'size_asc') return a.size - b.size;
            if (sort === 'modified_asc') return a.modified - b.modified;
            return b.modified - a.modified;
        });
        return filtered;
    };
    window.renderTable(filterSort(backups), '#backups-tbody', false);
    window.renderTable(filterSort(recycled), '#recycled-tbody', true);
};

window.renderTable = function(data, selector, isRecycled) {
    let html = '';
    if(!data.length) html = '<tr><td colspan="5" class="text-center text-muted py-4">No files found</td></tr>';
    else {
        data.forEach(f => {
            let actions = isRecycled ? 
                `<button class="btn btn-sm btn-info restore-btn" data-f="${f.name}" title="Restore"><i class="las la-undo"></i></button>
                 <button class="btn btn-sm btn-danger perm-delete-btn" data-f="${f.name}" title="Delete Permanently"><i class="las la-times"></i></button>` :
                `<button class="btn btn-sm btn-secondary view-btn" data-f="${f.name}" title="View Code"><i class="las la-eye"></i></button>
                 <a href="/admin/database/download/${f.name}" class="btn btn-sm btn-success" title="Download"><i class="las la-download"></i></a>
                 <button class="btn btn-sm btn-warning delete-btn" data-f="${f.name}" title="Move to Trash"><i class="las la-trash"></i></button>`;
            html += `<tr><td><input type="checkbox" class="form-check-input row-checkbox" value="${f.name}"></td><td><i class="las la-file-alt text-primary me-2"></i>${f.name}</td><td>${window.formatBytes(f.size)}</td><td>${new Date(f.modified * 1000).toLocaleString()}</td><td class="text-end">${actions}</td></tr>`;
        });
    }
    $(selector).html(html);
};

window.updateBulkUI = function() {
    let bCount = $('#backups-tbody .row-checkbox:checked').length;
    let rCount = $('#recycled-tbody .row-checkbox:checked').length;
    $('#bulk-actions-backups').toggle(bCount > 0); $('#bulk-actions-recycled').toggle(rCount > 0);
    $('#backup-selected-count').text(bCount + ' Selected'); $('#recycled-selected-count').text(rCount + ' Selected');
};

window.getChecked = function(tbody) { return $(tbody + ' .row-checkbox:checked').map((i,el) => $(el).val()).get(); };

window.performAction = function(action, files, from) {
    if(!files.length) return;
    $.post(routes.dbAction, { _token: csrfToken, action: action, files_list: files, from: from }, res => {
        toastr.success(res.message); window.loadDB(); $('#deleteConfirmationModal').modal('hide');
    });
};

window.showDeleteModal = function(files) {
    $('#deleteModalFilename').text(files.length > 1 ? files.length + ' files' : files[0]);
    $('#deleteConfirmationModal').modal('show');
};

window.createBackupAction = function() {
    let btn = $(this); btn.prop('disabled', true).html('<i class="las la-spinner fa-spin"></i>');
    $.post(routes.dbCreate, { _token: csrfToken }, res => {
        res.success ? toastr.success(res.message) : toastr.error(res.message); window.loadDB(); 
    }).always(() => btn.prop('disabled', false).html('<i class="las la-plus"></i> New Backup'));
};

// --- SQL VIEWER ---
window.handleViewSql = function() {
    let btn = $(this); let originalIcon = btn.html();
    btn.html('<i class="las la-spinner fa-spin"></i>').prop('disabled', true);
    $.get(routes.dbView, { file: btn.data('f'), from: 'backup' }, res => {
        if(res.success) {
            $('#sql-content-area').text(res.content); $('#sqlViewerModal').modal('show');
            if (typeof Prism !== 'undefined') Prism.highlightAll();
            window.resetSearch();
        } else toastr.error(res.message);
    }).always(() => btn.html(originalIcon).prop('disabled', false));
};

window.resetSearch = function() {
    $('#sql-search-input').val(''); $('#search-count-display').text('');
    searchMatches = []; currentMatchIndex = -1;
};

window.executeSearch = function() {
    let term = $('#sql-search-input').val().trim();
    let contentArea = $('#sql-content-area');
    contentArea.find('.sql-highlight').each(function() { $(this).replaceWith($(this).text()); });
    if (typeof Prism !== 'undefined') Prism.highlightAllUnder(contentArea[0]);
    if (!term) return;
    window.highlightTextRecursive(contentArea[0], term);
    searchMatches = contentArea.find('.sql-highlight');
    if (searchMatches.length > 0) {
        currentMatchIndex = 0; window.updateMatchDisplay(); window.scrollToMatch();
    } else {
        $('#search-count-display').text('0/0'); toastr.info('No matches found');
    }
};

window.highlightTextRecursive = function(element, term) {
    if (element.nodeType === 3) {
        let value = element.nodeValue;
        let idx = value.toLowerCase().indexOf(term.toLowerCase());
        if (idx >= 0) {
            let span = document.createElement('span');
            span.className = 'sql-highlight';
            span.textContent = value.substr(idx, term.length);
            let after = document.createTextNode(value.substr(idx + term.length));
            element.nodeValue = value.substr(0, idx);
            element.parentNode.insertBefore(span, element.nextSibling);
            element.parentNode.insertBefore(after, span.nextSibling);
        }
    } else if (element.nodeType === 1 && element.childNodes && !/(script|style)/i.test(element.tagName)) {
        for (let i = 0; i < element.childNodes.length; i++) window.highlightTextRecursive(element.childNodes[i], term);
    }
};

window.navigateMatch = function(direction) {
    if (!searchMatches.length) return;
    currentMatchIndex += direction;
    if (currentMatchIndex >= searchMatches.length) currentMatchIndex = 0;
    if (currentMatchIndex < 0) currentMatchIndex = searchMatches.length - 1;
    window.updateMatchDisplay(); window.scrollToMatch();
};

window.updateMatchDisplay = function() {
    $('.sql-highlight').removeClass('active');
    $(searchMatches[currentMatchIndex]).addClass('active');
    $('#search-count-display').text((currentMatchIndex + 1) + '/' + searchMatches.length);
};

window.scrollToMatch = function() {
    searchMatches[currentMatchIndex].scrollIntoView({ behavior: 'smooth', block: 'center' });
};

window.renderChart = function(stats) {
    $('#active-size').text(window.formatBytes(stats.active_size));
    $('#recycled-size').text(window.formatBytes(stats.recycled_size));
    $('#total-backup-size').text(window.formatBytes(stats.total_size));
    if(window.myChart) window.myChart.destroy();
    let ctx = document.getElementById('backup-chart');
    if(ctx) {
        window.myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                datasets: [{ label: 'Backups Created', data: stats.chart_data, backgroundColor: '#00b19d', borderRadius: 4 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true }, x: { grid: { display: false } } } }
        });
    }
};