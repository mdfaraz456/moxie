// app.js


if (typeof jQuery === 'undefined') {
    console.error('DEBUG: jQuery is required for app.js to function correctly.');
}


document.addEventListener("DOMContentLoaded", function () {
    console.log("DEBUG: DOMContentLoaded event fired.");

    try {
        document.querySelectorAll(".dropdown-menu.stop").forEach(e => e.addEventListener("click", ev => ev.stopPropagation()));
    } catch (e) { console.error("DEBUG: Error with dropdown menus:", e); }

    try {
        const themeColorToggle = document.getElementById("light-dark-mode");
        if (themeColorToggle) {
            themeColorToggle.addEventListener("click", function () {
                const currentTheme = document.documentElement.getAttribute("data-bs-theme");
                const newTheme = currentTheme === "light" ? "dark" : "light";
                document.documentElement.setAttribute("data-bs-theme", newTheme);
                const expiryDate = new Date();
                expiryDate.setFullYear(expiryDate.getFullYear() + 1);
                document.cookie = `theme=${newTheme};path=/;expires=${expiryDate.toUTCString()};SameSite=Lax`;

                // --- Sync Text Editors ---
                if (window.syncEditorTheme) {
                    window.syncEditorTheme();
                    // Additional check after a short delay to handle late-loading editors
                    setTimeout(window.syncEditorTheme, 500);
                    setTimeout(window.syncEditorTheme, 1500);
                }
            });
        }
    } catch (e) { console.error("DEBUG: Error with theme toggle:", e); }

    try {
        const collapsedToggle = document.querySelector(".mobile-menu-btn");
        const startbarOverlay = document.querySelector(".startbar-overlay");

        const handleSidebarToggle = () => {
            const currentState = document.body.getAttribute("data-sidebar-size") || 'default';
            const newState = currentState === "collapsed" ? "default" : "collapsed";
            document.body.setAttribute("data-sidebar-size", newState);
            localStorage.setItem('sidebarState', newState);
            console.log(`DEBUG: Sidebar toggle clicked. New state '${newState}' saved to localStorage.`);
        };

        const handleOverlayClick = () => {
            document.body.setAttribute("data-sidebar-size", "collapsed");
            localStorage.setItem('sidebarState', 'collapsed');
            console.log(`DEBUG: Sidebar overlay clicked. State set to 'collapsed' and saved.`);
        };

        const handleResize = () => {
            let newState;
            if (window.innerWidth >= 310 && window.innerWidth <= 1440) {
                newState = "collapsed";
            } else {
                newState = "default";
            }
            document.body.setAttribute("data-sidebar-size", newState);
            localStorage.setItem('sidebarState', newState);
            console.log(`DEBUG: Sidebar state on resize saved to localStorage: '${newState}'.`);
        };

        if (collapsedToggle) {
            collapsedToggle.addEventListener("click", handleSidebarToggle);
        }
        if (startbarOverlay) {
            startbarOverlay.addEventListener("click", handleOverlayClick);
        }
        window.addEventListener("resize", handleResize);

    } catch (e) { console.error("DEBUG: Error with sidebar management:", e); }

    try {
        [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]')).map(el => new bootstrap.Tooltip(el));
        [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]')).map(el => new bootstrap.Popover(el));
    } catch (e) { console.error("DEBUG: Error initializing tooltips/popovers:", e); }

    initVerticalMenu();
});

// --- 1. THEME SYNC ENGINE FOR TEXT EDITORS ---
window.syncEditorTheme = function () {
    if (typeof FCKeditorAPI === 'undefined') return;

    const isDark = document.documentElement.getAttribute("data-bs-theme") === "dark";
    const bgColor = isDark ? "#1a222c" : "#ffffff";
    const textColor = isDark ? "#cbd5e1" : "#000000";

    for (var name in FCKeditorAPI.Instances) {
        var instance = FCKeditorAPI.Instances[name];
        if (!instance) continue;

        var editingArea = instance.EditingArea;
        if (editingArea && editingArea.Window && editingArea.Window.document) {
            var doc = editingArea.Window.document;
            if (doc.body) {
                doc.body.style.backgroundColor = bgColor;
                doc.body.style.color = textColor;

                var styleId = 'fck-theme-style';
                var existingStyle = doc.getElementById(styleId);
                if (!existingStyle) {
                    var style = doc.createElement('style');
                    style.id = styleId;
                    doc.head.appendChild(style);
                    existingStyle = style;
                }
                existingStyle.innerHTML = `
                    body { background-color: ${bgColor} !important; color: ${textColor} !important; font-family: 'Inter', sans-serif !important; padding: 10px; }
                    a { color: #3498db; }
                `;
            }
        }

        var frame = document.getElementById(name + '___Frame');
        if (frame) {
            frame.style.border = isDark ? "1px solid rgba(255,255,255,0.1)" : "1px solid #dcdcdc";
            frame.style.borderRadius = "8px";
            // Also try to reach inner table
            var innerTable = frame.contentDocument ? frame.contentDocument.querySelector('table') : null;
            if (innerTable) innerTable.style.backgroundColor = isDark ? "#242b3d" : "#ffffff";
        }
    }
};

function windowScroll() {
    const topbar = document.getElementById("topbar-custom");
    if (topbar) {
        topbar.classList.toggle("nav-sticky", window.scrollY >= 50);
    }
}
window.addEventListener("scroll", windowScroll);

function initVerticalMenu() {
    try {
        const currentUrl = window.location.href.split(/[?#]/)[0];
        document.querySelectorAll(".navbar-nav a").forEach(element => {
            if (element.href === currentUrl) {
                element.classList.add("active");
                let parent = element.parentNode;
                if (parent) parent.classList.add("active");
                let collapse = element.closest(".collapse");
                while (collapse) {
                    collapse.classList.add("show");
                    const parentLink = collapse.parentElement.querySelector("[data-bs-toggle='collapse']");
                    if (parentLink) {
                        parentLink.classList.add("active");
                        parentLink.setAttribute("aria-expanded", "true");
                    }
                    collapse = collapse.parentElement.closest(".collapse");
                }
            }
        });
    } catch (e) { console.error("DEBUG: Error initializing vertical menu:", e); }
}




// --- GLOBAL BACKUP FUNCTION (Fixed for Laravel) ---
const createBackup = (btn) => {
    // Ensure toastr is available
    if (typeof toastr === 'undefined') {
        console.error('Required library toastr.js is not loaded.');
        return;
    }

    // 1. UI Updates (Spinner)
    const icon = btn.find('i');
    const originalIconClass = icon.attr('class');

    btn.prop('disabled', true);
    // Remove old classes and add spinner
    icon.removeClass().addClass('las la-spinner fa-spin fs-18 me-1 align-text-bottom');

    // 2. Determine Route (Use Global Config or Fallback)
    const url = (window.laravelConfig && window.laravelConfig.routes.backupCreate)
        ? window.laravelConfig.routes.backupCreate
        : '/admin/database/create';

    const token = (window.laravelConfig && window.laravelConfig.csrfToken)
        ? window.laravelConfig.csrfToken
        : $('meta[name="csrf-token"]').attr('content');

    // 3. Send AJAX Request
    $.post(url, { _token: token }, (res) => {
        if (res.success) {
            toastr.success(res.message, 'Backup Created');

            // 4. Refresh List if on Profile Page (Database Tab)
            // Check agar 'loadDB' function exist karta hai (Matlab hum Profile page par hain)
            if (typeof loadDB === 'function' && $('#databaseTab').length) {
                loadDB();
            }
        } else {
            toastr.error(res.message || 'Backup failed.', 'Error');
        }
    }, 'json')
        .fail((xhr) => {
            let errorMsg = 'A server error occurred.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            toastr.error(errorMsg, 'Server Error');
        })
        .always(() => {
            // 5. Reset Button
            icon.removeClass().addClass(originalIconClass);
            btn.prop('disabled', false);
        });
};

// Event Listener
/**
 * Investefy Admin - Professional Navigation Engine
 */
/**
 * Investefy Admin - Integrated SPA & Progress Engine
 * Standardizes navigation, backend operations, and UI consistency.
 */
window.App = {
    isNavigating: false,

    /**
     * Professional Top Progress Bar
     */
    progress: {
        timer: null,
        safetyTimer: null,
        start: function () {
            if (this.timer) clearInterval(this.timer);
            if (this.safetyTimer) clearTimeout(this.safetyTimer);

            const $bar = $('#top-progress-bar');
            $bar.stop().show().css({ 'width': '15%', 'opacity': '1', 'pointer-events': 'none' });

            // Ultra-Fast progress simulation
            let w = 15;
            this.timer = setInterval(() => {
                if (w < 90) {
                    w += Math.random() * 8;
                    $bar.css('width', w + '%');
                }
            }, 100);

            $('body').addClass('page-is-loading');

            // Safety Dropout: If navigation hangs for more than 5s, hide everything
            this.safetyTimer = setTimeout(() => {
                this.done();
                $('#preloader').fadeOut(300);
            }, 5000);
        },
        done: function () {
            if (this.timer) clearInterval(this.timer);
            if (this.safetyTimer) clearTimeout(this.safetyTimer);

            const $bar = $('#top-progress-bar');
            $bar.stop().animate({ width: '100%' }, 150, function () {
                $(this).fadeOut(300, () => $(this).css('width', '0%'));
                $('body').removeClass('page-is-loading');
            });
        }
    },

    /**
     * Cleanups UI artifacts before/after navigation
     */
    cleanupLayout: function () {
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css('overflow', '');
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            $('.modal').each(function () {
                const m = bootstrap.Modal.getInstance(this);
                if (m) m.hide();
            });
        }
    },

    /**
     * Primary Navigation Handler
     */
    navigate: function (url, pushState = true) {
        if (this.isNavigating) return;
        this.isNavigating = true;

        this.cleanupLayout();
        const $content = $('#ajax-content-inner');
        this.progress.start();
        $content.addClass('page-loading-out');

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'html',
            cache: false,
            timeout: 10000, // 10s Fail-safe
            success: (html) => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newInner = doc.getElementById('ajax-content-inner');
                const newTitle = doc.querySelector('title')?.innerText || 'Admin';

                if (!newInner) {
                    window.location.href = url;
                    return;
                }

                // Smooth Swap
                $content.html(newInner.innerHTML);
                document.title = newTitle;
                if (pushState) window.history.pushState({ url: url }, newTitle, url);

                // Re-initialize Everything
                this.syncSidebar(url);
                this.initUI();
                this.executeScripts(doc);
                this.progress.done();

                $content.removeClass('page-loading-out').addClass('page-loading-in');
                setTimeout(() => {
                    $content.removeClass('page-loading-in').addClass('page-ready');
                    window.scrollTo({ top: 0, behavior: 'auto' });
                    this.isNavigating = false;
                }, 200);
            },
            error: (xhr) => {
                this.isNavigating = false;
                this.progress.done();
                $content.removeClass('page-loading-out').addClass('page-ready');

                if (xhr.status === 404) {
                    toastr.error('The requested page was not found.', 'Navigation Error');
                } else if (xhr.statusText === 'timeout') {
                    toastr.warning('Connection slow. Loading page normally...', 'Network Lag');
                    window.location.href = url;
                } else {
                    // Fallback to normal browser load if SPA fails
                    window.location.href = url;
                }
            }
        });
    },

    reload: function () {
        this.navigate(window.location.href, false);
    },

    initUI: function () {
        if (typeof initVerticalMenu === 'function') initVerticalMenu();
        // Re-init standard Bootstrap elements
        [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]')).map(el => {
            const t = bootstrap.Tooltip.getInstance(el);
            if (t) t.dispose();
            return new bootstrap.Tooltip(el);
        });
        [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]')).map(el => {
            const p = bootstrap.Popover.getInstance(el);
            if (p) p.dispose();
            return new bootstrap.Popover(el);
        });
    },

    syncSidebar: function (url) {
        const path = url.split(/[?#]/)[0];
        $('.navbar-nav a').removeClass('active').parent().removeClass('active');
        $('.navbar-nav a').each(function () {
            if (this.href === path) {
                $(this).addClass('active').parent().addClass('active');
                $(this).closest('.collapse').addClass('show').prev().addClass('active');
            }
        });
    },

    /**
     * Enterprise Script Execution Wrapper
     * Extracts and re-runs scripts found in the new content
     */
    executeScripts: function (doc) {
        // Collect all scripts from the response
        const scripts = doc.querySelectorAll('script');
        scripts.forEach(oldScript => {
            const src = oldScript.getAttribute('src');
            const content = oldScript.innerHTML;

            // Skip core framework scripts
            if (src && (src.includes('jquery') || src.includes('bootstrap') || src.includes('toastr') || src.includes('app.js'))) return;

            const newScript = document.createElement('script');
            if (src) {
                // Append a timestamp to src to ensure re-execution in some browsers if needed
                newScript.src = src;
            } else if (content) {
                if (content.includes('document.write')) return;
                // Wrap in anonymous block to isolate scope and prevent let/const redeclaration errors
                newScript.text = `(function(){ ${content} })();`;
            }

            document.body.appendChild(newScript);
            // We usually don't remove right away for some complex plugins
            setTimeout(() => { if (newScript.parentNode) newScript.parentNode.removeChild(newScript); }, 100);
        });
    }
};

$(document).ready(function () {
    App.initUI();
    $('#preloader').fadeOut(500);
    setTimeout(() => { $('#preloader').remove(); }, 600);

    // AUTO-PROGRESS: Global listener for ALL AJAX actions (Add, Edit, Update, Delete)
    $(document).ajaxStart(function () {
        if (!App.isNavigating) App.progress.start();
    }).ajaxStop(function () {
        if (!App.isNavigating) App.progress.done();
    });

    // Navigation Interceptor
    const navSelector = '.navbar-nav a, .brand a, .dropdown-item, .nav-tabs a, .breadcrumb-item a, a.soft-nav, .page-title a';
    $(document).on('click', navSelector, function (e) {
        const $link = $(this);
        const href = $link.attr('href');

        // Skip specialized links
        if (!href || href === '#' || href.startsWith('javascript') || $link.attr('target') === '_blank' ||
            $link.hasClass('no-nav') || $link.data('bs-toggle')) return;

        // Inner-site links only
        if (href.indexOf(window.location.origin) === -1) return;

        e.preventDefault();
        App.navigate(href);
    });

    // FORCE PROGRESS ON ANY RELOAD/UNLOAD
    window.addEventListener('beforeunload', () => {
        App.progress.start();
        // Since the page is closing, we speed it up slightly for visual effect
        $('#top-progress-bar').css('transition', 'width 2s ease-in-out').css('width', '95%');
    });

    window.onpopstate = (e) => { if (e.state && e.state.url) App.navigate(e.state.url, false); };

    // Common Header Actions
    $('body').on('click', '#header-create-backup-btn', function (e) { e.preventDefault(); createBackup($(this)); });

    // --- CMS Card Collapse Toggle ---
    $(document).on('click', '.card-header-toggle', function (e) {
        e.preventDefault();
        const $this = $(this);
        const target = $this.attr('href') || $this.data('bs-target');
        if (target) {
            $(target).collapse('toggle');
            $this.closest('.cms-card').toggleClass('collapsed');
        }
    });

    // --- Global Modal Actions ---
    $(document).on('click', '#btn-confirm-delete', function () {
        const id = $('#global-delete-id').val();
        toastr.info('Deleting record: ' + id, 'Process Started');
        $('#globalDeleteModal').modal('hide');
        // Logic for deletion (AJAX) goes here in real implementation
    });

    $(document).on('click', '#btn-confirm-status', function () {
        const id = $('#global-status-id').val();
        const newVal = $('#global-status-new-value').val();
        toastr.success('Status updated for: ' + id, 'Success');
        $('#globalStatusModal').modal('hide');
        // Logic for status update (AJAX) goes here in real implementation
    });

    // --- Publish Card Status Edit Logic ---
    $(document).on('click', '#edit-status-link', function (e) {
        e.preventDefault();
        $('#status-display').hide();
        $('#status-edit-box').fadeIn(200);
    });

    // Generic handler for other publish rows to show life
    $(document).on('click', '.publish-row a:not(#edit-status-link)', function (e) {
        e.preventDefault();
        const type = $(this).closest('.publish-row').find('span').text().split(':')[0].trim();
        toastr.info(type + ' editing is currently locked for this profile level.', 'Advanced Settings');
    });

    $(document).on('click', '#cancel-status-btn', function (e) {
        e.preventDefault();
        $('#status-edit-box').hide();
        $('#status-display').fadeIn(200);
    });

    $(document).on('click', '#ok-status-btn', function () {
        const selectedText = $('#status_select option:selected').text();
        const selectedValue = $('#status_select').val();

        $('#status-text').text(selectedText);
        if (selectedValue == '1') {
            $('#status-text').removeClass('text-danger').addClass('text-success');
        } else {
            $('#status-text').removeClass('text-success').addClass('text-danger');
        }

        $('#status-edit-box').hide();
        $('#status-display').fadeIn(200);
        toastr.info('Status changed to ' + selectedText + '. Click Save to apply.', 'Status Updated');
    });

    // --- Auto Login Handler ---
    window.autoLogin = function (id) {
        toastr.warning('Initializing secure session for admin UID: ' + id, 'Auto Login');
        App.progress.start();
        setTimeout(() => {
            toastr.success('Success! You are now logged in as the selected administrator.', 'Session Active');
            App.progress.done();
        }, 1500);
    };

    // --- URL State & Path Router (Investefy Style) ---
    const handlePathRouter = () => {
        const path = window.location.pathname;
        const segments = path.split('/').filter(s => s !== '');

        // Expected segments: ['admin', 'module', 'action', 'id']
        const adminIndex = segments.indexOf('admin');
        if (adminIndex === -1) return;

        const action = segments[adminIndex + 2];
        const id = segments[adminIndex + 3];

        if (!action || action === 'list') {
            if (typeof showList === 'function') showList();
            return;
        }

        // Auto-detect and trigger module-specific functions
        if (action === 'add') {
            const addBtn = $('button[onclick*="add"]');
            if (addBtn.length) {
                addBtn.click();
            } else {
                // Fallback: Run standard module add functions
                ['addUser', 'addFaq', 'addVendor', 'addPlan', 'addPolicy', 'addCategory'].forEach(fn => {
                    if (typeof window[fn] === 'function') window[fn]();
                });
            }
        } else if (action === 'edit' && id) {
            const editBtn = $(`button[onclick*="edit(${id})"], button[onclick*="editContent(${id})"], button[onclick*="editLead(${id})"]`);
            if (editBtn.length) {
                editBtn.click();
            } else {
                // Fallback: Run standard module edit functions
                ['editUser', 'editFaq', 'editVendor', 'editPlan', 'editPolicy', 'editCategory', 'editContent', 'editLead'].forEach(fn => {
                    if (typeof window[fn] === 'function') window[fn](id);
                });
            }
        }
    };

    // Helper to update URL without refresh
    window.navigateTo = function (action, id = null) {
        const path = window.location.pathname;
        const segments = path.split('/').filter(s => s !== '');
        const adminIndex = segments.indexOf('admin');
        if (adminIndex === -1) return;

        const module = segments[adminIndex + 1];
        let newUrl = `/admin/${module}`;

        if (action && action !== 'list') {
            newUrl += `/${action}`;
            if (id) newUrl += `/${id}`;
        }

        if (window.location.pathname !== newUrl) {
            history.pushState({ action, id }, '', newUrl);
        }
        handlePathRouter();
    };

    // Hook into global buttons (Add/Edit/Back)
    $(document).on('click', '[onclick*="add"], [onclick*="edit"], [onclick*="showList"]', function (e) {
        // Prevent recursion if click is triggered by the router
        if (e.originalEvent === undefined) return;

        const onclick = $(this).attr('onclick');
        if (!onclick) return;

        // Prevent default only if we are taking over routing
        if (onclick.includes('add')) {
            e.preventDefault();
            navigateTo('add');
        } else if (onclick.includes('edit')) {
            e.preventDefault();
            const match = onclick.match(/\d+/);
            if (match) navigateTo('edit', match[0]);
        } else if (onclick.includes('showList')) {
            e.preventDefault();
            navigateTo('list');
        }
    });

    window.addEventListener('popstate', handlePathRouter);

    // Initial load detection
    $(function () {
        setTimeout(handlePathRouter, 150);
    });

    console.log("Investefy: Global Path-based Interface Engine Active.");
});
