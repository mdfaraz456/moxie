var dataTable;
var faqId = null;
var statusNewValue = null;

$(document).ready(function() {
    initFaqPage();
});

window.initFaqPage = function() {
    // --- 1. CONFIGURATION ---
    window.faqRoutes = window.faqRoutes || {}; // Ensure routes object exists

    // --- URL STATE CHECK ON LOAD ---
    var path = window.location.pathname;
    if (path.endsWith('/add')) {
        setTimeout(window.addFaq, 100);
    } else if (path.includes('/edit/')) {
        var id = path.split('/').pop();
        if(id && !isNaN(id)) setTimeout(function(){ window.editFaq(id); }, 100);
    }

// --- 2. DATA TABLE INIT (MATCHING ABOUT US) ---
    if ($('#datatable').length) {
        if ($.fn.DataTable.isDataTable('#datatable')) {
            $('#datatable').DataTable().destroy();
        }
        
        dataTable = $('#datatable').DataTable({
            "columnDefs": [{ "searchable": false, "orderable": false, "targets": 0 }],
            "order": [[ 2, "asc" ]], // Order by Question
            "pageLength": 25, 
            "lengthMenu": [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, "All"]],
            "language": {
                "search": "",
                "searchPlaceholder": "Search FAQs...",
                "paginate": { "previous": "<i class='las la-angle-left'></i>", "next": "<i class='las la-angle-right'></i>" }
            },
            
            // EXACT UI MATCH: Length/Filter on Top, Info/Paginate on Bottom with Background
            "dom": '<"row p-2"<"col-md-6"l><"col-md-6"f>>rt<"row p-2 bg-f-card"<"col-md-6"i><"col-md-6"p>>',
            
            "drawCallback": function() { 
                window.initTooltips();
                // Serial Number Logic (Column 0)
                this.api().column(0, {search:'applied', order:'applied'}).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1;
                });
                $('.dataTables_paginate > .pagination').addClass('pagination-rounded'); 
            }
        });
    }

// ... (Rest of initFaqPage) ...

/* --- DELETE & STATUS ACTIONS --- */

window.deleteFaq = function(id) {
    // 1. Set Hidden Input
    $('#global-delete-id').val(id);
    
    // 2. Bind Confirm Button
    $('#btn-confirm-delete').off('click').on('click', function() {
        let btn = $(this);
        btn.prop('disabled', true).text('Deleting...');
        
        $.post(window.faqRoutes.delete, { 
            _token: $('meta[name="csrf-token"]').attr('content'), 
            id: id 
        }, function(res) {
            if(res.success) {
                toastr.success(res.message);
                $('#globalDeleteModal').modal('hide');
                
                // Remove row from DataTable completely
                if(dataTable) {
                    var row = $('#row-' + id);
                    dataTable.row(row).remove().draw(false);
                } else {
                    $('#row-' + id).remove();
                }
            } else {
                toastr.error(res.message);
                $('#globalDeleteModal').modal('hide');
            }
        }).always(() => { btn.prop('disabled', false).text('Delete'); });
    });
    
    // 3. Show Modal
    $('#globalDeleteModal').modal('show');
};

/*
    Refactored to use Global Modal for Status Toggle
*/
window.confirmFaqStatus = function(id, currentStatus) {
    // 1. Calculate New Status
    let newStatus = (currentStatus == 1 || currentStatus == true) ? 0 : 1;
    
    // 2. Set Hidden Inputs for Modal
    $('#global-status-id').val(id);
    $('#global-status-new-value').val(newStatus);
    
    // 3. Bind Confirm Button
    $('#btn-confirm-status').off('click').on('click', function() {
        let btn = $(this);
        btn.prop('disabled', true).text('Updating...');
        
        $.post(window.faqRoutes.status, { 
            _token: $('meta[name="csrf-token"]').attr('content'), 
            id: id,
            status: newStatus // Ensure backend accepts this if needed, or just toggles
        }, function(res) {
            if(res.success) {
                toastr.success(res.message);
                $('#globalStatusModal').modal('hide');

                // 4. Update UI IMMEDIATELY (No Reload)
                let btn = $(`.toggle-status-btn[data-id="${id}"]`);
                // Toggle classes
                if(newStatus == 0) {
                    btn.removeClass('bg-success').addClass('bg-danger').text('Inactive');
                } else {
                    btn.removeClass('bg-danger').addClass('bg-success').text('Active');
                }
                
                // Update the onclick attribute to reflect the new status for next toggle
                btn.attr('onclick', `window.confirmFaqStatus(${id}, ${newStatus})`);

            } else {
                toastr.error(res.message);
            }
        }).always(() => { btn.prop('disabled', false).text('Update'); });
    });

    // 5. Show Modal
    $('#globalStatusModal').modal('show');
};

    window.initTooltips();
    window.loadCategories();

    // --- 3. PUBLISH WIDGET LOGIC ---
    // Make Publish Widget function exactly like About Us
    var setupWidget = function(key) {
        $(`#edit-${key}-link`).off('click').on('click', e => { e.preventDefault(); $(`#${key}-display`).hide(); $(`#${key}-edit-box`).slideDown('fast'); });
        $(`#cancel-${key}-btn`).off('click').on('click', e => { e.preventDefault(); $(`#${key}-edit-box`).hide(); $(`#${key}-display`).fadeIn('fast'); });
        $(`#ok-${key}-btn`).off('click').on('click', e => {
            e.preventDefault(); 
            var val = $(`#${key}_select`).val();
            var text = $(`#${key}_select option:selected`).text();
            $(`#${key}-text`).text(text);
            if(key === 'status') {
                // Requested Icon Change: Globe for status visual
                if(val == '1') { 
                    $(`#${key}-text`).removeClass('text-danger').addClass('text-success'); 
                    $('#status-icon').removeClass('la-file-alt').addClass('la-globe');
                } else { 
                    $(`#${key}-text`).removeClass('text-success').addClass('text-danger'); 
                    $('#status-icon').removeClass('la-globe').addClass('la-file-alt');
                }
            }
            $(`#${key}-edit-box`).hide(); $(`#${key}-display`).fadeIn('fast');
        });
    };
    setupWidget('status');

    // --- 4. FORM HANDLING ---
    // --- 4. FORM HANDLING ---

    // Initialize standard jQuery Validate on form submit
    $('#faqForm').validate({
        ignore: [], 
        errorElement: 'label',
        rules: {
            question: "required",
            category_id: "required",
            answer: {
                required: true,
                maxlength: 2000
            }
        },
        messages: {
            question: "Please enter a question.",
            category_id: "Please select a category.",
            answer: {
                required: "Please enter an answer.",
                maxlength: "Answer cannot exceed 2000 characters."
            }
        },
        errorPlacement: function(error, element) {
            error.addClass('mt-1 d-block text-danger small fw-bold'); // Add styling
            if (element.attr("name") == "category_id") {
                error.insertAfter("#category-container");
            } else if (element.attr("name") == "answer") {
                error.insertAfter(element.closest('.cms-card-body'));
            } else {
                error.insertAfter(element.closest('.input-group'));
            }
        },
        highlight: function(element) {
            if ($(element).attr("name") == "category_id") {
                $('#category-container').addClass('is-invalid');
            } else {
                $(element).closest('.input-group').addClass('is-invalid');
            }
        },
        unhighlight: function(element) {
            if ($(element).attr("name") == "category_id") {
                $('#category-container').removeClass('is-invalid');
                $(element).removeClass('is-invalid'); // Also remove from radio inputs
            } else {
                $(element).closest('.input-group').removeClass('is-invalid');
            }
        },
        submitHandler: function(form) {
            window.submitFaqForm(form);
        }
    });

    // Sync FCKEditor on Type & Submit
    window.FCKeditor_OnComplete = function(editorInstance) {
        editorInstance.Events.AttachEvent('OnSelectionChange', function() {
            var content = editorInstance.GetXHTML(true);
            $('#answer').val(content);
            if(content.trim().length > 0) {
                $('#answer-error').remove(); // Manually remove error if valid
            }
        });
        editorInstance.Events.AttachEvent('OnBlur', function() {
            $('#answer').trigger('blur'); // Trigger validation
        });
    };

    // --- 5. CATEGORY SEARCH ---
    $('#search-category').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $("#category-container .custom-selection-row").filter(function() {
            var text = $(this).find('label').text().toLowerCase();
            $(this).toggle(text.indexOf(value) > -1)
        });
    });

    // --- 6. FCKEDITOR DELAYED INIT ---
    setTimeout(window.initEditor, 500);

    // --- 7. CARD TOGGLE ANIMATION (Matching implementation) ---
    $('.card-header-toggle').off('click').on('click', function() {
        var target = $(this).attr('href') || $(this).data('bs-target');
        var icon = $(this).find('i.la-angle-down, i.la-angle-up'); // Ensure we target the toggle icon
        $(target).collapse('toggle');
        // Toggle icon classes on collapse events
        $(target).one('shown.bs.collapse', () => icon.removeClass('la-angle-down').addClass('la-angle-up'));
        $(target).one('hidden.bs.collapse', () => icon.removeClass('la-angle-up').addClass('la-angle-down'));
    });
};

/* --- SHARED FUNCTIONS --- */

window.initEditor = function() {
    if(typeof FCKeditor !== 'undefined') {
        if (document.getElementById('answer') && !document.getElementById('answer___Frame')) {
            var oFCKeditor = new FCKeditor('answer');
            oFCKeditor.BasePath = fckBasePath; 
            oFCKeditor.Height = 400;
            oFCKeditor.ReplaceTextarea();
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

/* --- PAGE NAVIGATION & FORM LOGIC --- */

window.resetFaqForm = function() {
    $('#faqForm')[0].reset();
    $('#faqForm').validate().resetForm(); // Reset validation errors
    $('#faqForm').find('.is-invalid').removeClass('is-invalid'); // Remove error classes
    $('label.error').remove(); // Remove error labels manually if any persist
    
    // Clear Editor
    if(typeof FCKeditorAPI !== 'undefined') {
        try { FCKeditorAPI.GetInstance('answer').SetHTML(''); } catch(e){}
    } else {
        $('#answer').val('');
    }
    
    // Reset Categories
    window.currentFaqCategoryId = null;
    $('input[name="category_id"]').prop('checked', false);
    $('.custom-selection-row').removeClass('bg-light');
    $('#category-container').removeClass('is-invalid').next('label.error').remove();
    $('#category-container').siblings('.error-icon').remove(); // Extra safety
};

window.addFaq = function() {
    // 1. Reset State First
    window.resetFaqForm();

    // URL Update
    if (!window.location.pathname.includes('/add')) {
        window.history.pushState({ url: window.faqRoutes.baseUrl + '/add' }, 'Add New FAQ', window.faqRoutes.baseUrl + '/add');
    }

    $('#form-main-title').text('Add New FAQ');
    $('#submission_type').val('add');
    $('#faq_id').val('');
    
    // Status Default
    $('#status_select').val('1'); 
    $('#status-text').text('Active').removeClass('text-danger').addClass('text-success');
    
    window.submissionType = 'add';
    
    $('#list-view-section').addClass('d-none');
    $('#form-view-section').removeClass('d-none').addClass('d-block');
};

window.editFaq = function(id) {
    // 1. Reset State First
    window.resetFaqForm();

    if (!window.location.pathname.includes('/edit/' + id)) {
        window.history.pushState({ url: window.faqRoutes.baseUrl + '/edit/' + id }, 'Edit FAQ', window.faqRoutes.baseUrl + '/edit/' + id);
    }
    // Show form immediately for better UX
    $('#list-view-section').addClass('d-none');
    $('#form-view-section').removeClass('d-none').addClass('d-block');
    
    $.get(window.faqRoutes.get + '/' + id, function(res) {
        if(res.success) {
            let data = res.data;
            $('#form-main-title').text('Edit FAQ');
            $('#submission_type').val('update');
            $('#faq_id').val(data.id);
            
            $('input[name="question"]').val(data.question);
            
            // Set Editor Content
            if(typeof FCKeditorAPI !== 'undefined') {
                try { FCKeditorAPI.GetInstance('answer').SetHTML(data.answer); } catch(e){}
            } else {
                 $('#answer').val(data.answer);
            }
            
            // Set Status Widget
            $('#status_select').val(data.status);
            $('#status-text').text(data.status ? 'Active' : 'Inactive')
                             .removeClass('text-success text-danger')
                             .addClass(data.status ? 'text-success' : 'text-danger');

            // Select Category
            window.selectCategory(data.category_id);
            
            window.submissionType = 'update';
        } else {
            toastr.error(res.message);
            window.showList();
        }
    });
};

window.showList = function() {
    window.history.pushState({ url: window.faqRoutes.baseUrl }, 'Manage FAQs', window.faqRoutes.baseUrl);
    $('#form-view-section').removeClass('d-block').addClass('d-none');
    $('#list-view-section').removeClass('d-none');
};

window.submitFaqForm = function(form) {
    // Sync Editor Content Final Check
    if(typeof FCKeditorAPI !== 'undefined') {
        try {
             var oEditor = FCKeditorAPI.GetInstance('answer');
             if(oEditor) {
                 $('#answer').val(oEditor.GetXHTML(true));
             }
        } catch(e){}
    }
    
    // Double check validity (though submitHandler implies valid)
    if(!$('#faqForm').valid()) return;

    let formData = new FormData(form);
    let url = (window.submissionType === 'update') ? window.faqRoutes.update : window.faqRoutes.store;
    
    // Disable Button
    var btn = $('#saveBtn');
    var originalText = btn.html();
    btn.prop('disabled', true).html('<i class="las la-spinner la-spin"></i> Saving...');

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if(response.success) {
                toastr.success(response.message);
                // Reload page to reflect changes in SSR Table
                setTimeout(() => { location.href = window.faqRoutes.baseUrl; }, 500);
            } else {
                toastr.error(response.message || 'Error occurred');
                btn.prop('disabled', false).html(originalText);
            }
        },
        error: function(err) {
            btn.prop('disabled', false).html(originalText);
            if(err.status === 422) {
                let errors = err.responseJSON.errors;
                for(let key in errors) toastr.error(errors[key][0]);
            } else {
                toastr.error('Something went wrong');
            }
        }
    });
};

/* --- CATEGORY LOGIC --- */


/* --- CATEGORY LOGIC --- */

/* --- CATEGORY LOGIC --- */

window.selectCategory = function(id) {
    if(!id) return;
    window.currentFaqCategoryId = id;
    
    // 1. Visual Selection
    let radio = $(`input[name="category_id"][value="${id}"]`);
    if(radio.length) {
        radio.prop('checked', true);
        $('.custom-selection-row').removeClass('bg-light');
        $(`#category-item-${id}`).addClass('bg-light');
        
        // 2. Clear Validation Error if selected
        if(typeof radio.valid === 'function') {
            radio.valid(); 
        } 
        
        // Explicit cleanup for Category container validation
        $('#category-container').removeClass('is-invalid');
        $('#category-container').find('.is-invalid').removeClass('is-invalid');
        $('#category-container').next('label.error').remove();
        // Also remove any separate error icon if it exists as a sibling
        $('#category-container').siblings('.error-icon').remove(); 
        // If standard error class is applied to inputs
        $('input[name="category_id"]').removeClass('error is-invalid');
    }
};

window.loadCategories = function() {
    $.get(window.faqRoutes.categories, function(res) {
        let container = $('#category-container');
        let html = '';
        let categories = res.data || res;
        if(!Array.isArray(categories)) categories = [];

        if(categories.length === 0) {
            html = '<div class="p-3 text-center text-muted small">No categories found. Add one below.</div>';
        } else {
            categories.forEach(cat => {
                // Status Icon Logic
                let statusClass = cat.status ? 'text-success' : 'text-danger';
                let statusIcon = cat.status ? 'la-eye' : 'la-eye-slash';
                let statusTitle = cat.status ? 'Active' : 'Inactive';
                let toggleFn = `window.confirmCategoryStatus(${cat.id}, ${cat.status})`;
                let deleteFn = `window.confirmCategoryDelete(${cat.id})`;

                html += `
                <div class="form-check custom-selection-row" id="category-item-${cat.id}">
                    <input class="form-check-input" type="radio" name="category_id" value="${cat.id}" id="category-${cat.id}" onclick="event.stopPropagation();">
                    <div class="form-check-label-wrapper">
                        <div class="label-content" onclick="$('#category-${cat.id}').prop('checked', true).trigger('change');">
                            <label for="category-${cat.id}">${cat.name}</label>
                        </div>
                        <div class="item-actions">
                            <i class="las ${statusIcon} action-icon ${statusClass}" 
                               id="cat-status-icon-${cat.id}"
                               onclick="${toggleFn}" 
                               data-bs-toggle="tooltip" 
                               title="${statusTitle}"></i>
                               
                            <i class="las la-pen action-icon" 
                               onclick="window.editCategoryInline(${cat.id}, '${cat.name.replace(/'/g, "\\'")}')" 
                               data-bs-toggle="tooltip" 
                               title="Edit"></i>
                               
                            <i class="las la-trash action-icon delete-btn" 
                               onclick="${deleteFn}" 
                               data-bs-toggle="tooltip" 
                               title="Delete"></i>
                        </div>
                    </div>
                </div>`;
            });
        }
        container.html(html);
        window.initTooltips();
        
        // Re-apply selection if exists (Race condition fix)
        if(window.currentFaqCategoryId) {
            window.selectCategory(window.currentFaqCategoryId);
        }
        
        // Bind Change Event for Real-time Selection & Validation
        $('input[name="category_id"]').off('change').on('change', function() {
            window.selectCategory($(this).val());
        });
    });
};

window.saveCategoryInline = function() {
    let name = $('#cat_name_inline').val();
    let id = $('#cat_id_inline').val();
    
    if(!name) { 
        // Manual validation error placement
        $('#cat_name_inline').closest('.input-group').addClass('is-invalid');
        if(!$('#cat_name_inline-error').length) {
            $('<label id="cat_name_inline-error" class="error" for="cat_name_inline">This field is required.</label>').insertAfter('#cat_name_inline').closest('.input-group');
        }
        return; 
    }
    $('#cat_name_inline').closest('.input-group').removeClass('is-invalid');
    $('#cat_name_inline-error').remove();

    let url = id ? window.faqRoutes.categoryUpdate : window.faqRoutes.categoryStore;
    let data = { _token: $('meta[name="csrf-token"]').attr('content'), name: name };
    if(id) data.id = id;

    $.post(url, data, function(res) {
        if(res.success) {
            toastr.success(res.message);
            window.resetCategoryFormInline();
            // Reload list to ensure UI is updated with new/edited item
            window.loadCategories();
        } else {
            toastr.error(res.message);
        }
    }).fail(function(xhr) {
        let err = xhr.responseJSON;
        if(err && err.errors && err.errors.name) {
             // Insert error AFTER the input-group div, not inside it
             var inputGroup = $('#cat_name_inline').closest('.input-group');
             inputGroup.addClass('is-invalid');
             $('<label id="cat_name_inline-error" class="error">'+err.errors.name[0]+'</label>').insertAfter(inputGroup);
        } else {
             toastr.error('Error saving category');
        }
    });
};

window.editCategoryInline = function(id, name) {
    $('#cat_id_inline').val(id);
    $('#cat_name_inline').val(name);
    $('#cat-form-title').text('Edit Category');
    $('#add-category-form').slideDown();
    $('.add-master-trigger').hide();
};

window.resetCategoryFormInline = function() {
    $('#cat_name_inline').val('');
    $('#cat_id_inline').val('');
    $('#cat-form-title').text('Add Category');
    $('#add-category-form').slideUp();
    $('.add-master-trigger').show();
    $('#cat_name_inline-error').remove();
    $('.input-group').removeClass('is-invalid');
};

// --- GLOBAL MODAL LOGIC FOR CATEGORY STATUS ---
window.confirmCategoryStatus = function(id, currentStatus) {
    // 1. Calculate New Status
    let newStatus = (currentStatus == 1 || currentStatus == true) ? 0 : 1;
    
    // 2. Set Hidden Inputs for Modal
    $('#global-status-id').val(id);
    $('#global-status-new-value').val(newStatus);
    
    // 3. Bind Confirm Button
    $('#btn-confirm-status').off('click').on('click', function() {
        let btn = $(this);
        btn.prop('disabled', true).text('Updating...');
        
        $.post(window.faqRoutes.categoryStatus, { 
            _token: $('meta[name="csrf-token"]').attr('content'), 
            id: id,
            status: newStatus 
        }, function(res) {
            if(res.success) {
                toastr.success(res.message);
                $('#globalStatusModal').modal('hide');
                
                // 4. Update UI IMMEDIATELY (No Reload)
                let icon = $(`#cat-status-icon-${id}`);
                // Remove old classes fully
                icon.removeClass('la-eye la-eye-slash text-success text-danger');
                
                if(newStatus == 1) {
                    icon.addClass('la-eye text-success');
                    icon.attr('data-bs-original-title', 'Active');
                    // Update onclick to toggle BACK to 0 next time
                    // CRITICAL: Must use onclick attribute replacement to ensure next click sends correct status
                    icon.attr('onclick', `window.confirmCategoryStatus(${id}, 1)`); 
                } else {
                    icon.addClass('la-eye-slash text-danger');
                    icon.attr('data-bs-original-title', 'Inactive');
                    // Update onclick to toggle BACK to 1 next time
                    icon.attr('onclick', `window.confirmCategoryStatus(${id}, 0)`);
                }
                
                // Refresh Tooltip
                var tooltipInstance = bootstrap.Tooltip.getInstance(icon[0]);
                if(tooltipInstance) { tooltipInstance.dispose(); }
                new bootstrap.Tooltip(icon[0]);

            } else {
                toastr.error(res.message);
            }
        }).always(() => { btn.prop('disabled', false).text('Update'); });
    });

    // 5. Show Modal
    $('#globalStatusModal').modal('show');
};

// --- GLOBAL MODAL LOGIC FOR CATEGORY DELETE ---
window.confirmCategoryDelete = function(id) {
    // 1. Set Hidden Input
    $('#global-delete-id').val(id);
    
    // 2. Bind Confirm Button
    $('#btn-confirm-delete').off('click').on('click', function() {
        let btn = $(this);
        btn.prop('disabled', true).text('Deleting...');
        
        $.post(window.faqRoutes.categoryDelete, { 
            _token: $('meta[name="csrf-token"]').attr('content'), 
            id: id 
        }, function(res) {
            if(res.success) {
                toastr.success(res.message);
                $('#globalDeleteModal').modal('hide');
                
                // 3. Remove Item from DOM (Real-time)
                $(`#category-item-${id}`).slideUp('fast', function() { $(this).remove(); });
                
                // Clear selection if deleted item was selected
                if(window.currentFaqCategoryId == id) {
                    window.currentFaqCategoryId = null;
                }
            } else {
                toastr.error(res.message);
                $('#globalDeleteModal').modal('hide');
            }
        }).always(() => { btn.prop('disabled', false).text('Delete'); });
    });
    
    // 3. Show Modal
    $('#globalDeleteModal').modal('show');
};


// End of file cleanup
// Original deleteFaq and confirmFaqStatus were replaced by the versions inside initFaqPage or above.
// Ensuring no duplicates exist here.
