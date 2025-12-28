(function () {
  try {
    console.log("notifications.js loaded");
    function buildApiCandidates() {
      var candidates = [];
      try {
        var appBase = window.APP_BASE_URL || "";
        if (appBase) {
          appBase = String(appBase).replace(/\\/g, "/");
          if (!appBase.endsWith("/")) appBase += "/";
          if (appBase.match(/\/public\/?$/)) {
            appBase = appBase.replace(/\/public\/?$/, "/");
          }
          if (/^https?:\/\//i.test(appBase)) {
            candidates.push(appBase + "api/notifications.php");
          } else {
            candidates.push(
              location.origin + appBase + "api/notifications.php"
            );
            candidates.push(appBase + "api/notifications.php");
          }
        }
      } catch (e) {}
      candidates.push("/api/notifications.php");
      candidates.push("../api/notifications.php");
      candidates.push("api/notifications.php");
      return candidates;
    }
    var apiCandidates = buildApiCandidates();
    if (window.API_NOTIFICATIONS_URL) {
      try {
        apiCandidates.unshift(String(window.API_NOTIFICATIONS_URL));
      } catch (e) {}
    }
    var apiUrl = apiCandidates[0];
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
        var eventId =
          n.event_id ||
          n.related_event_id ||
          n.relatedEventId ||
          n.related_event ||
          n.relatedEvent ||
          null;
        li.className = "dropdown-item position-relative";
        li.style.whiteSpace = "normal";
        li.style.cursor = eventId ? "pointer" : "default";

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

        if (eventId) {
          console.log(
            "attach click listener for notif id=" +
              (n.id || "") +
              " event_id=" +
              (eventId || "")
          );
          li.addEventListener("click", function (ev) {
            if (ev.target.closest && ev.target.closest("button")) return;

            const go = function () {
              console.log(
                "notification clicked, will navigate to event_id=" +
                  (n.event_id || "")
              );
              try {
                var base = window.APP_BASE_URL || "";
                if (base) {
                  base = String(base).replace(/\\/g, "/");
                  if (!/^https?:\/\//i.test(base)) {
                    base =
                      location.origin +
                      (base.startsWith("/") ? base : "/" + base);
                  }
                  if (!base.endsWith("/")) base += "/";
                } else {
                  base =
                    location.origin +
                    (location.pathname.endsWith("/")
                      ? location.pathname
                      : location.pathname.replace(/\/[^\/]*$/, "/"));
                }
                var url =
                  base + "events/view.php?id=" + encodeURIComponent(eventId);
                console.debug("notification click navigate to", url);
                setTimeout(function () {
                  window.location.href = url;
                }, 50);
              } catch (e) {
                window.location.href =
                  "events/view.php?id=" + encodeURIComponent(eventId);
              }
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
                  // update badge from server-provided unread when available
                  if (j && typeof j.unread !== "undefined") {
                    updateBadges(parseInt(j.unread) || 0);
                  } else {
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
                }
                // navigate after mark-read completes
                try {
                  setTimeout(go, 10);
                } catch (e) {
                  go();
                }
              })
              .catch((err) => {
                console.error("Mark read error", err);
                go();
              });
          });
        }
        li.dataset.id = n.id || "";

        const actions = document.createElement("div");
        actions.style.marginTop = "8px";
        actions.style.display = "flex";
        actions.style.gap = "6px";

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
              if (j && (j.success || j.ok || j.deleted || j.result)) {
                li.remove();
                if (j && typeof j.unread !== "undefined") {
                  updateBadges(parseInt(j.unread) || 0);
                } else {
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
              } else if (j && j.error) {
                alert("Gagal menghapus: " + j.error);
                delBtn.disabled = false;
                delBtn.textContent = "Hapus";
              } else {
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
        const controller = new AbortController();
        const timeoutMs = 5000;
        const timeout = setTimeout(() => controller.abort(), timeoutMs);
        var fetchUrl = apiUrl;
        try {
          fetchUrl =
            apiUrl +
            (apiUrl.indexOf("?") === -1 ? "?" : "&") +
            "include_read=1";
        } catch (e) {}

        const res = await fetch(fetchUrl, {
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
        if (data && data.diagnostic) {
          console.debug("notifications.diagnostic", data.diagnostic);
        }
        renderList(desktopList, items, false);
        renderList(mobileList, items, true);
        var unreadCount =
          data && typeof data.unread !== "undefined"
            ? parseInt(data.unread)
            : items.filter((i) => !i.is_read).length || 0;
        updateBadges(unreadCount);
      } catch (err) {
        if (desktopList)
          desktopList.innerHTML =
            '<div class="dropdown-item text-center text-danger py-2">Failed to load</div>';
        if (mobileList)
          mobileList.innerHTML =
            '<div class="dropdown-item text-center text-danger py-2">Failed to load</div>';
        updateBadges(0);
        console.error("Notification load error", err);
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

    loadNotifications();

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
    } catch (e) {}
  } catch (err) {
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
