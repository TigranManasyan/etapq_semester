import $ from 'jquery';

const $count = () => $('#notif-count');
const $items = () => $('#notif-items');
const $empty = () => $('#notif-empty');

function renderItems(items) {
    $items().empty();
    if (! items.length) {
        $empty().show();
        return;
    }
    $empty().hide();
    items.forEach(function (n) {
        const html = `
            <a href="#" class="dropdown-item js-notif" data-id="${n.id}">
                <div><strong>${escapeHtml(n.title || '')}</strong></div>
                <div class="small">${escapeHtml(n.body || '')}</div>
            </a>`;
        $items().append(html);
    });
}

function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
        return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]);
    });
}

function setBadge(count) {
    if (count > 0) {
        $count().text(count).removeClass('d-none');
    } else {
        $count().addClass('d-none');
    }
}

function refresh() {
    if (! document.getElementById('notif-dropdown')) return;
    $.get('/notifications/unread').done(function (data) {
        setBadge(data.count);
        renderItems(data.items);
    });
}

function bindHandlers() {
    $(document).on('click', '.js-notif', function (e) {
        e.preventDefault();
        const id = $(this).data('id');
        $.post(`/notifications/${id}/read`).done(refresh);
    });

    $(document).on('click', '#notif-mark-all', function (e) {
        e.preventDefault();
        $.post('/notifications/read-all').done(refresh);
    });
}

document.addEventListener('DOMContentLoaded', function () {
    if (! document.getElementById('notif-dropdown')) return;
    bindHandlers();
    refresh();

    // Subscribe to real-time channel for the current user.
    const meta = document.querySelector('meta[name="user-id"]');
    const userId = meta?.getAttribute('content');
    if (window.Echo && userId) {
        window.Echo.private(`App.Models.User.${userId}`)
            .notification(function (n) {
                window.toast?.(n.title || 'New notification', 'info');
                refresh();
            });
    }
});
