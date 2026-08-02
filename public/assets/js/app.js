(function () {
    // Mobile sidebar toggle
    var toggle = document.getElementById('sidebarToggle');
    var sidebar = document.getElementById('appSidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    // Notification bell: poll unread notifications every 60s
    function loadNotifications() {
        var badge = document.getElementById('notif-badge');
        var list = document.getElementById('notif-list');
        if (!badge || !list || !window.APP_BASE_URL) return;

        fetch(window.APP_BASE_URL + '/notifications', { credentials: 'same-origin' })
            .then(function (res) { return res.ok ? res.json() : null; })
            .then(function (data) {
                if (!data) return;

                if (data.unread_count > 0) {
                    badge.textContent = data.unread_count;
                    badge.classList.remove('d-none');
                } else {
                    badge.classList.add('d-none');
                }

                list.innerHTML = '';
                if (!data.notifications || data.notifications.length === 0) {
                    list.innerHTML = '<li class="text-muted small px-2">No notifications</li>';
                    return;
                }
                data.notifications.forEach(function (n) {
                    var li = document.createElement('li');
                    li.innerHTML = '<a class="dropdown-item small ' + (n.is_read == 0 ? 'fw-bold' : '') + '" href="' + (n.link || '#') + '">' +
                        n.title + '<div class="text-muted fw-normal">' + (n.message || '') + '</div></a>';
                    list.appendChild(li);
                });
            })
            .catch(function () { /* silent: notifications are non-critical */ });
    }

    if (document.getElementById('notif-badge')) {
        loadNotifications();
        setInterval(loadNotifications, 60000);
    }
})();
