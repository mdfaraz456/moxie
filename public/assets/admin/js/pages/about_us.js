var dataTable;
var statusId = null;
var statusNewValue = null;

$(document).ready(function() {
    initAboutUsPage();
});

window.initAboutUsPage = function() {
    // --- 1. DATA TABLE INIT ---
    if ($('#datatable').length) {
        if ($.fn.DataTable.isDataTable('#datatable')) {
            $('#datatable').DataTable().destroy();
        }
        dataTable = $('#datatable').DataTable({
            "columnDefs": [{ "searchable": false, "orderable": false, "targets": 0 }],
            "order": [[ 2, "asc" ]], // Order by Title
            "pageLength": 25,
            "lengthMenu": [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, "All"]],
            "language": {
                "search": "",
                "searchPlaceholder": "Search contents...",
                "paginate": { "previous": "<i class='las la-angle-left'></i>", "next": "<i class='las la-angle-right'></i>" }
            },
            "dom": '<"row p-2"<"col-md-6"l><"col-md-6"f>>rt<"row p-2 bg-f-card"<"col-md-6"i><"col-md-6"p>>',
            "drawCallback": function() { 
                window.initTooltips();
                // Serial Number Logic
                this.api().column(0, {search:'applied', order:'applied'}).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1;
                });
            }
        });
    }

    window.initTooltips();
    
    // --- 3. PUBLISH WIDGET LOGIC (Separated) ---
    var setupWidget = function(key) {
        $(`#edit-${key}-link`).off('click').on('click', e => { e.preventDefault(); $(`#${key}-display`).hide(); $(`#${key}-edit-box`).slideDown('fast'); });
        $(`#cancel-${key}-btn`).off('click').on('click', e => { e.preventDefault(); $(`#${key}-edit-box`).hide(); $(`#${key}-display`).fadeIn('fast'); });
        $(`#ok-${key}-btn`).off('click').on('click', e => {
            e.preventDefault(); 
            var val = $(`#${key}_select`).val();
            var text = $(`#${key}_select option:selected`).text();
            $(`#${key}-text`).text(text);
            if(key === 'status') {
                if(val == '1') { $(`#${key}-text`).removeClass('text-danger').addClass('text-success'); $('#saveBtn').html('<i class="las la-check-circle"></i> Publish'); }
                else { $(`#${key}-text`).removeClass('text-success').addClass('text-danger'); $('#saveBtn').html('<i class="las la-save"></i> Save Draft'); }
            }
            $(`#${key}-edit-box`).hide(); $(`#${key}-display`).fadeIn('fast');
        });
    };
    setupWidget('status');

    // --- 2. CARD TOGGLE ANIMATION ---
    $('.card-header-toggle').off('click').on('click', function() {
        var target = $(this).attr('href') || $(this).data('bs-target');
        var icon = $(this).find('i');
        $(target).collapse('toggle');
        $(target).one('shown.bs.collapse', () => icon.removeClass('la-angle-down').addClass('la-angle-up'));
        $(target).one('hidden.bs.collapse', () => icon.removeClass('la-angle-up').addClass('la-angle-down'));
    });

    // --- 3. VALIDATION ---
    $('#aboutUsForm').validate({
        errorElement: 'label',
        rules: { title: "required", content: "required" },
        submitHandler: function(form) { window.submitContentForm(form); }
    });

    // --- 4. URL STATE CHECK ---
    var path = window.location.pathname;
    var segments = path.split('/').filter(Boolean);
    if (segments.includes('edit')) window.editContent(segments.pop());

    // FCKEDITOR Delayed Init
    setTimeout(window.initFCKEditor, 500);
};

window.initFCKEditor = function() {
    if(typeof FCKeditor !== 'undefined') {
        if (document.getElementById('content_editor') && !document.getElementById('content_editor___Frame')) {
            var oFCKeditor = new FCKeditor('content_editor');
            oFCKeditor.BasePath = fckBasePath; 
            oFCKeditor.Height = 400;
            oFCKeditor.ReplaceTextarea();
            
            // Auto-Sync theme once loaded
            window.FCKeditor_OnComplete = function(instance) {
                if (window.syncEditorTheme) window.syncEditorTheme();
            };
        }
    }
};

window.initTooltips = function() {
    [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]')).map(el => {
        var t = bootstrap.Tooltip.getInstance(el);
        if(t) t.dispose();
        return new bootstrap.Tooltip(el);
    });
};

// Logic moved inside initAboutUsPage

window.showList = function() {
    $('#list-view-section').removeClass('d-none');
    $('#form-view-section').addClass('d-none');
    window.history.pushState({ url: window.aboutUsRoutes.baseUrl }, 'About Us List', window.aboutUsRoutes.baseUrl);
    window.resetForm();
};

window.resetForm = function() {
    $('#aboutUsForm')[0].reset();
    $('#content_id').val('');
    $('#status_select').val('1'); $('#status-text').text('Active').removeClass('text-danger').addClass('text-success');
    $('.input-group').removeClass('is-invalid'); $('label.error').remove();
    if(typeof FCKeditorAPI !== 'undefined') { try { FCKeditorAPI.GetInstance('content_editor').SetHTML(''); } catch(e){} }
};

window.editContent = function(id) {
    if (!window.location.pathname.includes('/edit/'+id)) window.history.pushState({ url: window.aboutUsRoutes.baseUrl + '/edit/' + id }, 'Edit About Us', window.aboutUsRoutes.baseUrl + '/edit/' + id);
    $('#list-view-section').addClass('d-none');
    $('#form-view-section').removeClass('d-none');
    $.get(window.aboutUsRoutes.get + "/" + id, res => {
        if(res.success) {
            var d = res.data;
            $('#content_id').val(d.id);
            $('input[name="title"]').val(d.title);
            var sVal = d.status == 1 ? '1' : '0';
            $('#status_select').val(sVal);
            $('#status-text').text(sVal == '1' ? 'Active' : 'Inactive');
            if(sVal == '1') { $('#status-text').removeClass('text-danger').addClass('text-success'); $('#saveBtn').html('<i class="las la-check-circle"></i> Publish'); }
            else { $('#status-text').removeClass('text-success').addClass('text-danger'); $('#saveBtn').html('<i class="las la-save"></i> Save Draft'); }
            if(typeof FCKeditorAPI !== 'undefined') { try { FCKeditorAPI.GetInstance('content_editor').SetHTML(d.content); } catch(e){} }
            else { $('#content_editor').val(d.content); }
            $('#published-date-text').text(d.formatted_created_at);
        }
    });
};

window.submitContentForm = function(form) {
    if(typeof FCKeditorAPI !== 'undefined') { try { $('#content_editor').val(FCKeditorAPI.GetInstance('content_editor').GetXHTML(true)); } catch(e){} }
    var formData = new FormData(form);
    formData.set('status', $('#status_select').val());
    var btn = $('#saveBtn');
    var originalText = btn.html();
    btn.prop('disabled', true).html('<i class="las la-spinner la-spin"></i> Saving...');
    $.ajax({
        url: window.aboutUsRoutes.update, type: 'POST', data: formData, contentType: false, processData: false,
        success: function(res) {
            toastr.success(res.message);
            setTimeout(() => { if (window.App && window.App.navigate) window.App.navigate(window.aboutUsRoutes.baseUrl); else location.href = window.aboutUsRoutes.baseUrl; }, 500); 
        },
        error: function(xhr) {
            btn.prop('disabled', false).html(originalText);
            if(xhr.responseJSON.errors) $.each(xhr.responseJSON.errors, (k,v) => toastr.error(v[0]));
            else toastr.error("An error occurred.");
        }
    });
};

$(document).off('click', '.toggle-status-btn').on('click', '.toggle-status-btn', function() {
    statusId = $(this).data('id');
    var current = $(this).data('status');
    statusNewValue = current ? 0 : 1;
    $('#global-status-id').val(statusId);
    $('#global-status-new-value').val(statusNewValue);
    $('#globalStatusModal').modal('show');
});

$('#btn-confirm-status').off('click').on('click', function() {
    var btn = $(this);
    btn.prop('disabled', true).text('Updating...');
    $.post(window.aboutUsRoutes.status + '/' + statusId, { _token: $('meta[name="csrf-token"]').attr('content') }, res => {
        if(res.success) { 
            toastr.success(res.message); 
            $('#globalStatusModal').modal('hide'); 
            var btnEl = $(`.toggle-status-btn[data-id="${statusId}"]`);
            btnEl.text(res.newState ? 'Active' : 'Inactive').removeClass('bg-success bg-danger').addClass(res.newState ? 'bg-success' : 'bg-danger').data('status', res.newState);
        } else { toastr.error('Failed to update.'); }
    }).always(() => { btn.prop('disabled', false).text('Update'); });
});
