var dataTable;
var statusId = null;
var statusNewValue = null;

$(document).ready(function() {
    initCategoriesPage();
});

window.initCategoriesPage = function() {
    // --- 1. DATA TABLE INIT ---
    if ($('#datatable').length) {
        if ($.fn.DataTable.isDataTable('#datatable')) {
            $('#datatable').DataTable().destroy();
        }
        dataTable = $('#datatable').DataTable({
            "columnDefs": [{ "searchable": false, "orderable": false, "targets": 0 }],
            "order": [[ 1, "asc" ]], 
            "language": {
                "search": "",
                "searchPlaceholder": "Search categories...",
                "paginate": { "previous": "<i class='las la-angle-left'></i>", "next": "<i class='las la-angle-right'></i>" }
            },
            "dom": '<"row p-2"<"col-md-6"l><"col-md-6"f>>rt<"row p-2 bg-f-card"<"col-md-6"i><"col-md-6"p>>',
            "drawCallback": function() { 
                window.initTooltips();
                this.api().column(0, {search:'applied', order:'applied'}).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1;
                });
            }
        });
    }

    window.initTooltips();
    
    // --- 2. PUBLISH WIDGET LOGIC ---
    var setupWidget = function(key) {
        $(`#edit-${key}-link`).off('click').on('click', e => { e.preventDefault(); $(`#${key}-display`).hide(); $(`#${key}-edit-box`).slideDown('fast'); });
        $(`#cancel-${key}-btn`).off('click').on('click', e => { e.preventDefault(); $(`#${key}-edit-box`).hide(); $(`#${key}-display`).fadeIn('fast'); });
        $(`#ok-${key}-btn`).off('click').on('click', e => {
            e.preventDefault(); 
            var val = $(`#${key}_select`).val();
            var text = $(`#${key}_select option:selected`).text();
            $(`#${key}-text`).text(text);
            if(key === 'status') {
                if(val == '1') { $(`#${key}-text`).removeClass('text-danger').addClass('text-success'); }
                else { $(`#${key}-text`).removeClass('text-success').addClass('text-danger'); }
            }
            $(`#${key}-edit-box`).hide(); $(`#${key}-display`).fadeIn('fast');
        });
    };
    setupWidget('status');

    // --- 3. CARD TOGGLE ANIMATION ---
    $('.card-header-toggle').off('click').on('click', function() {
        var target = $(this).attr('href') || $(this).data('bs-target');
        var icon = $(this).find('i');
        $(target).collapse('toggle');
        $(target).one('shown.bs.collapse', () => icon.removeClass('la-angle-down').addClass('la-angle-up'));
        $(target).one('hidden.bs.collapse', () => icon.removeClass('la-angle-up').addClass('la-angle-down'));
    });

    // --- 4. VALIDATION ---
    $('#categoryForm').validate({
        errorElement: 'label',
        rules: { 
            name: "required"
        },
        submitHandler: function(form) { window.submitCategoryForm(form); }
    });

    // --- 5. URL STATE CHECK ---
    var path = window.location.pathname;
    var segments = path.split('/').filter(Boolean);
    if (segments.includes('add')) window.addCategory();
    else if (segments.includes('edit')) window.editCategory(segments.pop());
};

window.initTooltips = function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
};

window.showList = function() {
    $('#list-view-section').removeClass('d-none');
    $('#form-view-section').addClass('d-none');
    window.history.pushState({ url: window.categoryRoutes.baseUrl }, 'Categories List', window.categoryRoutes.baseUrl);
    window.resetForm();
};

window.resetForm = function() {
    $('#categoryForm')[0].reset();
    $('#category_id').val('');
    $('#submission_type').val('add');
    $('#form-main-title').text('Add New Category');
    $('#saveBtn').html('<i class="las la-check-circle"></i> Save Category');
    
    $('#status_select').val('1'); 
    $('#status-text').text('Active').removeClass('text-danger').addClass('text-success');
    
    $('.input-group').removeClass('is-invalid'); 
    $('label.error').remove();
};

window.addCategory = function() {
    if (!window.location.pathname.includes('/add')) {
        window.history.pushState({ url: window.categoryRoutes.baseUrl + '/add' }, 'Add Category', window.categoryRoutes.baseUrl + '/add');
    }
    window.resetForm();
    $('#submission_type').val('add');
    $('#form-main-title').text('Add New Category');
    $('#list-view-section').addClass('d-none');
    $('#form-view-section').removeClass('d-none');
};

window.editCategory = function(id) {
    if (!window.location.pathname.includes('/edit/'+id)) {
        window.history.pushState({ url: window.categoryRoutes.baseUrl + '/edit/' + id }, 'Edit Category', window.categoryRoutes.baseUrl + '/edit/' + id);
    }
    $('#list-view-section').addClass('d-none');
    $('#form-view-section').removeClass('d-none');
    $('#form-main-title').text('Edit Category');
    $('#submission_type').val('update');
    $('#saveBtn').html('<i class="las la-check-circle"></i> Update Category');

    $.get(window.categoryRoutes.get + "/" + id, res => {
        if(res.success) {
            var d = res.data;
            $('#category_id').val(d.id);
            $('input[name="name"]').val(d.name);
            $('input[name="sort_order"]').val(d.sort_order);
            
            var sVal = d.status == 1 ? '1' : '0';
            $('#status_select').val(sVal);
            $('#status-text').text(sVal == '1' ? 'Active' : 'Inactive');
            if(sVal == '1') { $('#status-text').removeClass('text-danger').addClass('text-success'); }
            else { $('#status-text').removeClass('text-success').addClass('text-danger'); }
            
            $('#updated-date-text').text(d.formatted_updated_at);
        }
    });
};

window.submitCategoryForm = function(form) {
    var formData = new FormData(form);
    var type = $('#submission_type').val();
    var url = type === 'add' ? window.categoryRoutes.store : window.categoryRoutes.update;
    
    var btn = $('#saveBtn');
    var originalText = btn.html();
    
    btn.prop('disabled', true).html('<i class="las la-spinner la-spin"></i> Saving...');
    
    $.ajax({
        url: url, 
        type: 'POST', 
        data: formData, 
        contentType: false, 
        processData: false,
        success: function(res) {
            toastr.success(res.message);
            setTimeout(() => { 
                if (window.App && window.App.navigate) window.App.navigate(window.categoryRoutes.baseUrl); 
                else location.href = window.categoryRoutes.baseUrl; 
            }, 500); 
        },
        error: function(xhr) {
            btn.prop('disabled', false).html(originalText);
            if(xhr.responseJSON.errors) $.each(xhr.responseJSON.errors, (k,v) => toastr.error(v[0]));
            else toastr.error("An error occurred.");
        }
    });
};

window.deleteCategory = function(id) {
    if(confirm('Are you sure you want to delete this category? All FAQs under this category will also be deleted.')) {
        $.post(window.categoryRoutes.delete + '/' + id, { _token: $('meta[name="csrf-token"]').attr('content') }, function(res) {
            if(res.success) {
                toastr.success(res.message);
                $(`#row-${id}`).fadeOut(function() { $(this).remove(); });
            } else {
                toastr.error(res.message);
            }
        });
    }
};

$(document).off('click', '.toggle-status-btn').on('click', '.toggle-status-btn', function() {
    var btn = $(this);
    var id = btn.data('id');
    var current = btn.data('status');
    
    if($('#globalStatusModal').length) {
        statusId = id;
        statusNewValue = current ? 0 : 1;
        $('#global-status-id').val(statusId);
        $('#global-status-new-value').val(statusNewValue);
        $('#globalStatusModal').modal('show');
        
        $('#btn-confirm-status').off('click').on('click', function() {
             var b = $(this);
             b.prop('disabled', true).text('Updating...');
             $.post(window.categoryRoutes.status + '/' + statusId, { _token: $('meta[name="csrf-token"]').attr('content') }, res => {
                if(res.success) { 
                    toastr.success(res.message); 
                    $('#globalStatusModal').modal('hide'); 
                    var btnEl = $(`.toggle-status-btn[data-id="${statusId}"]`);
                    btnEl.text(res.newState ? 'Active' : 'Inactive')
                         .removeClass('bg-success bg-danger')
                         .addClass(res.newState ? 'bg-success' : 'bg-danger')
                         .data('status', res.newState);
                } else { toastr.error('Failed to update.'); }
            }).always(() => { b.prop('disabled', false).text('Update'); });
        });
        
    } else {
        $.post(window.categoryRoutes.status + '/' + id, { _token: $('meta[name="csrf-token"]').attr('content') }, res => {
            if(res.success) {
                toastr.success(res.message);
                btn.text(res.newState ? 'Active' : 'Inactive')
                   .removeClass('bg-success bg-danger')
                   .addClass(res.newState ? 'bg-success' : 'bg-danger')
                   .data('status', res.newState);
            } else {
                toastr.error('Failed to update.');
            }
        });
    }
});
