/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 15 - Homework 15 (jQuery & AJAX Frontend)
 */

$(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || '';
    const appScript = $('meta[name="app-script"]').attr('content') || 'index.php';

    // Send CSRF and AJAX identification headers on every jQuery AJAX request
    $.ajaxSetup({
        headers: {
            'X-CSRF-Token': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        }
    });

    function apiUrl(route) {
        return appScript + '?route=' + encodeURIComponent(route);
    }

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function showSpinner() {
        $('#loading-overlay').stop(true, true).fadeIn(100);
    }

    function hideSpinner() {
        $('#loading-overlay').stop(true, true).fadeOut(120);
    }

    function showToast(type, message, retryCallback) {
        const $toast = $('<div>').addClass('toast toast-' + type);
        $toast.append($('<span>').text(message));

        if (typeof retryCallback === 'function') {
            const $retry = $('<button type="button" class="toast-retry">Retry</button>');
            $retry.on('click', function () {
                $toast.remove();
                retryCallback();
            });
            $toast.append($retry);
        }

        $('#toast-container').append($toast);
        setTimeout(function () {
            $toast.fadeOut(250, function () {
                $(this).remove();
            });
        }, retryCallback ? 7000 : 3500);
    }

    // Only activate AJAX product handlers on the products index page
    if ($('#ajax-products-page').length === 0) {
        return;
    }

    function renderRow(p) {
        const thumb = p.image_url
            ? '<img src="' + escapeHtml(p.image_url) + '" alt="' + escapeHtml(p.name) + '" class="table-thumb">'
            : '<span class="thumb-empty">No Img</span>';

        return [
            '<tr data-product-id="' + escapeHtml(p.id) + '">',
            '<td>' + thumb + '</td>',
            '<td><a href="' + escapeHtml(p.show_url) + '"><strong>' + escapeHtml(p.name) + '</strong></a></td>',
            '<td><span class="cat-badge">' + escapeHtml(p.category_name || 'Uncategorized') + '</span></td>',
            '<td>$' + Number(p.price).toFixed(2) + '</td>',
            '<td class="card-actions">',
            '<a href="' + escapeHtml(p.show_url) + '" class="btn btn-secondary btn-sm">View</a>',
            '<a href="' + escapeHtml(p.edit_url) + '" class="btn btn-sm">Edit</a>',
            '<a href="#" class="btn btn-danger btn-sm js-delete-product" data-id="' + escapeHtml(p.id) + '" data-name="' + escapeHtml(p.name) + '">Delete</a>',
            '</td>',
            '</tr>'
        ].join('');
    }

    function loadProducts() {
        const search = $.trim($('#search-input').val());
        const categoryId = $('#category-filter').val();

        $.ajax({
            url: apiUrl('/api/products'),
            method: 'GET',
            dataType: 'json',
            data: {
                search: search,
                category_id: categoryId
            },
            beforeSend: showSpinner,
            success: function (res) {
                const $tbody = $('#products-tbody');
                $tbody.empty();

                if (!res.success || !res.data || res.data.length === 0) {
                    $tbody.append('<tr><td colspan="5" style="text-align:center; padding:24px; color:#64748b;">No products found.</td></tr>');
                    $('#products-summary').text('Showing 0 products.');
                    return;
                }

                $.each(res.data, function (_, item) {
                    $tbody.append(renderRow(item));
                });

                const total = res.meta ? res.meta.total : res.data.length;
                $('#products-summary').html('Showing ' + res.data.length + ' of <strong>' + escapeHtml(total) + '</strong> products.');
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Something went wrong while loading products. Please try again.';
                showToast('error', msg, loadProducts);
            },
            complete: hideSpinner
        });
    }

    // Load live data via AJAX on page ready
    loadProducts();

    // Debounced live search (300ms)
    let searchTimer = null;
    $('#search-input').on('keyup input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadProducts, 300);
    });

    // Category filter change
    $('#category-filter').on('change', loadProducts);

    // Filter form submit intercepted
    $('#product-filter-form').on('submit', function (e) {
        e.preventDefault();
        loadProducts();
    });

    // Clear filters button
    $('#clear-filters-btn').on('click', function () {
        $('#search-input').val('');
        $('#category-filter').val('');
        loadProducts();
    });

    // Modal helpers
    const $modal = $('#add-product-modal');
    function openModal() {
        $('#modal-errors').hide().empty();
        $modal.css('display', 'flex').hide().fadeIn(180);
    }
    function closeModal() {
        $modal.fadeOut(150);
    }

    $('#open-add-modal').on('click', openModal);
    $('.modal-close').on('click', closeModal);
    $modal.on('click', function (e) {
        if (e.target === this) {
            closeModal();
        }
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && $modal.is(':visible')) {
            closeModal();
        }
    });

    // Create product via AJAX with FormData (supports image upload)
    $('#ajax-product-form').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.set('csrf_token', csrfToken);

        $.ajax({
            url: apiUrl('/api/products'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            beforeSend: showSpinner,
            success: function (res) {
                if (res.success && res.data) {
                    $('#ajax-product-form')[0].reset();
                    closeModal();
                    showToast('success', res.message || 'Product created successfully.');
                    loadProducts();
                }
            },
            error: function (xhr) {
                const payload = xhr.responseJSON;
                const $errBox = $('#modal-errors');
                $errBox.empty();
                if (payload && payload.errors && Object.keys(payload.errors).length > 0) {
                    const $list = $('<ul>').css('margin', '0');
                    $.each(payload.errors, function (_, message) {
                        $list.append($('<li>').text(message));
                    });
                    $errBox.append($list).show();
                } else {
                    const msg = (payload && payload.message) ? payload.message : 'Something went wrong. Please try again.';
                    $errBox.text(msg).show();
                    showToast('error', msg);
                }
            },
            complete: hideSpinner
        });
    });

    // Delete product via AJAX DELETE with confirm + fadeOut
    $(document).on('click', '.js-delete-product', function (e) {
        e.preventDefault();
        const id = $(this).data('id');
        const name = $(this).data('name');
        const $row = $(this).closest('tr');

        if (!confirm('Are you sure you want to delete "' + name + '"?')) {
            return;
        }

        $.ajax({
            url: apiUrl('/api/products/' + id),
            method: 'DELETE',
            dataType: 'json',
            beforeSend: showSpinner,
            success: function (res) {
                if (res.success) {
                    $row.fadeOut(280, function () {
                        $(this).remove();
                        if ($('#products-tbody tr').length === 0) {
                            $('#products-tbody').append('<tr><td colspan="5" style="text-align:center; padding:24px; color:#64748b;">No products found.</td></tr>');
                        }
                    });
                    showToast('success', res.message || 'Product deleted successfully.');
                }
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Failed to delete product. Please try again.';
                showToast('error', msg);
            },
            complete: hideSpinner
        });
    });
});
