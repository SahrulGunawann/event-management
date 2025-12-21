// Notifications loader + actions
(function () {
  try {
    console.debug("notifications.js initialized");
    const apiUrl =
      typeof window !== "undefined" && window.APP_BASE_URL
        ? window.APP_BASE_URL + "/api/notifications.php"
        : "api/notifications.php";
    const mobileList = document.getElementById("notificationListMobile");
    const desktopList = document.getElementById("notificationList");
    const mobileBadge = document.getElementById("notifBadgeMobile");
    const desktopBadge = document.getElementById("notifBadge");

    function setLoading(el, small) {
      if (!el) return;
      el.innerHTML =
        '<div class="dropdown-item text-center text-muted ' +
        (small ? "py-2" : "py-3") +
        '"><i class="fas fa-spinner fa-spin me-2"></i>Loading...</div>';
    }

    function formatTime(ts) {
      try {
        const d = new Date(ts);
        return d.toLocaleString();
      } catch (e) {
        return ts;
      }
    }

    function renderList(container, items, small) {
      if (!container) return;
      container.innerHTML = "";
      if (!items || items.length === 0) {
        container.innerHTML =
          '<div class="dropdown-item text-center text-muted ' +
          (small ? "py-2" : "py-3") +
          '"><i class="fas fa-bell-slash me-2"></i>No notifications</div>';
        return;
      }

      items.forEach((n) => {
        const li = document.createElement("li");
        li.className = "dropdown-item position-relative";
        li.style.whiteSpace = "normal";
        li.style.cursor = n.event_id ? "pointer" : "default";

        // Styling untuk notifikasi belum dibaca vs sudah dibaca
        if (!n.is_read) {
          li.style.backgroundColor = "#f0f7ff";
          li.style.borderLeft = "4px solid #007bff";
          li.style.paddingLeft = "12px";
        } else {
          li.style.opacity = "0.7";
        }

        const title = document.createElement("div");
        title.className = n.is_read ? "text-muted" : "fw-bold";
        title.textContent = n.title || "Notification";

        const msg = document.createElement("div");
        msg.className = "small text-muted";
        msg.textContent = n.message || "";

        const meta = document.createElement("div");
        meta.className = "small text-muted mt-1";
        meta.textContent = formatTime(n.created_at || n.createdAt || "");

        // Tambahkan badge untuk notifikasi belum dibaca
        if (!n.is_read) {
          const badge = document.createElement("span");
          badge.className = "badge bg-primary position-absolute";
          badge.style.top = "10px";
          badge.style.right = "10px";
          badge.style.fontSize = "0.65rem";
          badge.textContent = "Baru";
          li.appendChild(badge);
        }

        li.appendChild(title);
        if (msg.textContent) li.appendChild(msg);
        li.appendChild(meta);

        // If notification links to event, make entire li clickable and mark as read
        if (n.event_id) {
          li.addEventListener("click", function (ev) {
            // Don't navigate if clicking on action buttons
            if (ev.target.closest && ev.target.closest("button")) return;

            const go = function () {
              window.location.href =
                "event-view.php?id=" + encodeURIComponent(n.event_id);
            };

            if (n.is_read) return go();

            fetch(apiUrl, {
              method: "POST",
              credentials: "same-origin",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({
                action: "mark_read",
                notification_id: n.id,
              }),
            })
              .then((r) => r.json())
              .then((j) => {
                if (j && (j.success || j.ok || j.result)) {
                  n.is_read = true;
                  try {
                    title.classList.remove("fw-bold");
                    title.classList.add("text-muted");
                  } catch (e) {}
                  try {
                    let curr =
                      parseInt(
                        desktopBadge?.textContent ||
                          mobileBadge?.textContent ||
                          "0"
                      ) || 0;
                    curr = Math.max(0, curr - 1);
                    updateBadges(curr);
                  } catch (e) {}
                }
                go();
              })
              .catch((err) => {
                console.error("Mark read error", err);
                go();
              });
          });
        }
        li.dataset.id = n.id || "";

        // Actions container
        const actions = document.createElement("div");
        actions.style.marginTop = "8px";
        actions.style.display = "flex";
        actions.style.gap = "6px";

        // Delete button
        const delBtn = document.createElement("button");
        delBtn.type = "button";
        delBtn.className = "btn btn-sm btn-outline-danger";
        delBtn.textContent = "Hapus";
        delBtn.addEventListener("click", function (ev) {
          ev.preventDefault();
          ev.stopPropagation();
          if (!n.id) return;
          if (!confirm("Hapus notifikasi ini?")) return;
          delBtn.disabled = true;
          delBtn.textContent = "Menghapus...";
          fetch(apiUrl, {
            method: "POST",
            credentials: "same-origin",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ action: "delete", notification_id: n.id }),
          })
            .then((r) => r.json())
            .then((j) => {
              // if success remove from DOM and update badges
              if (j && (j.success || j.ok || j.deleted || j.result)) {
                li.remove();
                // decrement badge if possible
                try {
                  let curr =
                    parseInt(
                      desktopBadge?.textContent ||
                        mobileBadge?.textContent ||
                        "0"
                    ) || 0;
                  curr = Math.max(0, curr - 1);
                  updateBadges(curr);
                } catch (e) {}
              } else if (j && j.error) {
                alert("Gagal menghapus: " + j.error);
                delBtn.disabled = false;
                delBtn.textContent = "Hapus";
              } else {
                // fallback: reload list
                loadNotifications();
              }
            })
            .catch((err) => {
              console.error("Delete error", err);
              alert("Gagal menghapus notifikasi");
              delBtn.disabled = false;
              delBtn.textContent = "Hapus";
            });
        });

        actions.appendChild(delBtn);
        li.appendChild(actions);

        container.appendChild(li);
      });
    }

    function updateBadges(unreadCount) {
      if (desktopBadge) {
        desktopBadge.textContent = unreadCount > 0 ? String(unreadCount) : "";
        desktopBadge.style.display = unreadCount > 0 ? "" : "none";
      }
      if (mobileBadge) {
        mobileBadge.textContent = unreadCount > 0 ? String(unreadCount) : "";
        mobileBadge.style.display = unreadCount > 0 ? "" : "none";
      }
    }

    async function loadNotifications() {
      setLoading(mobileList, true);
      setLoading(desktopList, false);
      try {
        // Add timeout to avoid spinner hanging forever when server doesn't respond
        const controller = new AbortController();
        const timeoutMs = 5000;
        const timeout = setTimeout(() => controller.abort(), timeoutMs);
        const res = await fetch(apiUrl, {
          credentials: "same-origin",
          signal: controller.signal,
        });
        clearTimeout(timeout);
        if (!res.ok) {
          if (res.status === 401) {
            renderList(desktopList, []);
            renderList(mobileList, []);
            updateBadges(0);
            return;
          }
          throw new Error("HTTP " + res.status);
        }
        const data = await res.json();
        const items = data && data.notifications ? data.notifications : [];
        renderList(desktopList, items, false);
        renderList(mobileList, items, true);
        updateBadges(data.count || items.filter((i) => !i.is_read).length || 0);
      } catch (err) {
        if (desktopList)
          desktopList.innerHTML =
            '<div class="dropdown-item text-center text-danger py-2">Failed to load</div>';
        if (mobileList)
          mobileList.innerHTML =
            '<div class="dropdown-item text-center text-danger py-2">Failed to load</div>';
        updateBadges(0);
        console.error("Notification load error", err);
        // If aborted due to timeout, give user-friendly message
        if (err && err.name === "AbortError") {
          if (desktopList)
            desktopList.innerHTML =
              '<div class="dropdown-item text-center text-warning py-2">Request timed out</div>';
          if (mobileList)
            mobileList.innerHTML =
              '<div class="dropdown-item text-center text-warning py-2">Request timed out</div>';
        }
      }
    }

    // Load when script runs and also when dropdown toggles
    loadNotifications();

    // Reload when dropdowns are opened (Bootstrap emits show.bs.dropdown)
    try {
      const dd = document.getElementById("notificationDropdown");
      if (dd && dd.addEventListener) {
        dd.addEventListener("show.bs.dropdown", function () {
          setTimeout(loadNotifications, 80);
        });
      }
      const ddm = document.getElementById("notificationDropdownMobile");
      if (ddm && ddm.addEventListener) {
        ddm.addEventListener("show.bs.dropdown", function () {
          setTimeout(loadNotifications, 80);
        });
      }
    } catch (e) {
      // fallback: if Bootstrap events not available, no-op
    }
  } catch (err) {
    console.error("notifications.js top-level error", err);
    try {
      if (desktopList)
        desktopList.innerHTML =
          '<div class="dropdown-item text-center text-danger py-2">Failed to load</div>';
      if (mobileList)
        mobileList.innerHTML =
          '<div class="dropdown-item text-center text-danger py-2">Failed to load</div>';
    } catch (e) {}
  }
})();
