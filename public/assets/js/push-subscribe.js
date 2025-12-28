(function () {
  "use strict";

  function urlBase64ToUint8Array(base64String) {
    if (!base64String) return null;
    const padding = "=".repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding)
      .replace(/-/g, "+")
      .replace(/_/g, "/");
    const rawData = atob(base64);
    const outputArray = new Uint8Array(rawData.length);
    for (let i = 0; i < rawData.length; ++i) {
      outputArray[i] = rawData.charCodeAt(i);
    }
    return outputArray;
  }

  async function ensureServiceWorkerRegistered() {
    if (!("serviceWorker" in navigator))
      throw new Error("Service Worker not supported");
    try {
      const candidates = [];
      try {
        if (window.APP_BASE_URL) {
          let base = window.APP_BASE_URL;
          if (base && base.substr(-1) !== "/") base += "/";
          candidates.push(
            (/^https?:\/\//i.test(base)
              ? base
              : location.origin +
                (base.charAt(0) === "/" ? base : "/" + base)) + "sw.js"
          );
        }
      } catch (e) {}

      try {
        const idx = location.pathname.indexOf("/public/");
        if (idx !== -1) {
          const root = location.pathname.substring(0, idx + "/public/".length);
          let inferred = root;
          if (inferred.charAt(0) !== "/") inferred = "/" + inferred;
          candidates.push(location.origin + inferred + "sw.js");
        }
      } catch (e) {}

      try {
      } catch (e) {}

      candidates.push("sw.js");
      candidates.push("/sw.js");

      let lastErr = null;
      for (const p of candidates) {
        try {
          await navigator.serviceWorker.register(p);
          return await navigator.serviceWorker.ready;
        } catch (err) {
          lastErr = err;
          console.warn("SW register failed for", p, err);
        }
      }
      throw lastErr;
    } catch (err) {
      console.error("SW register error", err);
      throw err;
    }
  }

  async function subscribeAndSend(reg) {
    if (!reg) reg = await ensureServiceWorkerRegistered();
    try {
      const existing = await reg.pushManager.getSubscription();
      if (existing) return existing;
      const vapid = window.VAPID_PUBLIC_KEY || "";
      const applicationServerKey = urlBase64ToUint8Array(vapid);
      const sub = await reg.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey,
      });
      const subscribePath =
        window.API_PUSH_SUBSCRIBE_URL ||
        (window.APP_BASE_URL && window.APP_BASE_URL !== "/"
          ? window.APP_BASE_URL + "push-subscribe.php"
          : "push-subscribe.php");

      await fetch(subscribePath, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(sub),
      });
      return sub;
    } catch (err) {
      console.error("subscribe error", err);
      throw err;
    }
  }

  async function unsubscribeAndNotifyServer() {
    if (!("serviceWorker" in navigator)) {
      return false;
    }
    try {
      const reg = await navigator.serviceWorker.ready;
      const sub = await reg.pushManager.getSubscription();
      if (!sub) {
        return false;
      }
      try {
        await sub.unsubscribe();
      } catch (e) {
        console.warn("unsubscribe failed", e);
      }

      const unsubscribePath =
        window.APP_BASE_URL && window.APP_BASE_URL !== "/"
          ? window.APP_BASE_URL.replace(/\/$/, "") + "/api/push-unsubscribe.php"
          : "api/push-unsubscribe.php";

      const res = await fetch(unsubscribePath, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ endpoint: sub.endpoint }),
      });
      try {
        window.dispatchEvent(new CustomEvent("push-unsubscribe-success"));
      } catch (e) {}
      return res.ok;
    } catch (err) {
      console.error("unsubscribe error", err);
      return false;
    }
  }

  async function getServerSubCount() {
    try {
      const statusPath =
        window.APP_BASE_URL && window.APP_BASE_URL !== "/"
          ? window.APP_BASE_URL.replace(/\/$/, "") + "/api/push-unsubscribe.php"
          : "api/push-unsubscribe.php";
      const res = await fetch(statusPath, {
        method: "GET",
        credentials: "same-origin",
      });
      if (!res.ok) return 0;
      const j = await res.json();
      return parseInt(j.count || 0, 10);
    } catch (e) {
      console.warn("getServerSubCount error", e);
      return 0;
    }
  }

  async function unsubscribeAllForUser() {
    try {
      if ("serviceWorker" in navigator) {
        const reg = await navigator.serviceWorker.ready;
        const sub = await reg.pushManager.getSubscription();
        if (sub) {
          try {
            await sub.unsubscribe();
          } catch (e) {
            console.warn("unsubscribe current failed", e);
          }
        }
      }
    } catch (e) {
      console.warn("unsubscribeAllForUser: sw error", e);
    }

    try {
      const statusPath =
        window.APP_BASE_URL && window.APP_BASE_URL !== "/"
          ? window.APP_BASE_URL.replace(/\/$/, "") + "/api/push-unsubscribe.php"
          : "api/push-unsubscribe.php";
      const res = await fetch(statusPath, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ all: true }),
      });
      if (!res.ok) return 0;
      const j = await res.json();
      return j.deleted || 0;
    } catch (e) {
      console.error("unsubscribeAllForUser error", e);
      return 0;
    }
  }

  async function refreshPushButton() {
    try {
      const btn = document.getElementById("pushUnsubscribeBtn");
      if (!btn) return;
      const serverCount = await getServerSubCount();
      let hasLocal = false;
      try {
        if ("serviceWorker" in navigator) {
          const reg = await navigator.serviceWorker.ready;
          const sub = await reg.pushManager.getSubscription();
          hasLocal = !!sub;
        }
      } catch (e) {
        console.warn("refreshPushButton sw check failed", e);
      }

      if (serverCount > 0 || hasLocal) {
        btn.innerHTML =
          '<i class="fas fa-bell-slash me-2"></i>Nonaktifkan Notifikasi';
        btn.dataset.subscribed = "1";
      } else {
        btn.innerHTML = '<i class="fas fa-bell me-2"></i>Aktifkan Notifikasi';
        btn.dataset.subscribed = "0";
      }
    } catch (e) {
      console.error("refreshPushButton error", e);
    }
  }

  async function ensureSubscribedFromGesture() {
    if (!("Notification" in window)) {
      alert("Browser tidak mendukung Notifications API");
      return false;
    }
    try {
      if (Notification.permission === "granted") {
        const sub = await subscribeAndSend().catch(() => null);

        return !!sub;
      }
      if (Notification.permission === "denied") {
        alert(
          "Notifikasi diblokir di pengaturan browser. Ubah di Site settings."
        );
        return false;
      }
      const p = await Notification.requestPermission();

      if (p === "granted") {
        const reg = await ensureServiceWorkerRegistered();
        const s = await subscribeAndSend(reg).catch(() => null);
        try {
          window.dispatchEvent(new CustomEvent("push-subscribe-success"));
        } catch (e) {}
        return !!s;
      } else {
        console.warn("Permission not granted:", p);
        return false;
      }
    } catch (e) {
      console.error("ensureSubscribedFromGesture error", e);
      return false;
    }
  }

  function attachListeners() {
    try {
      const el = document.getElementById("notificationDropdown");
      const elm = document.getElementById("notificationDropdownMobile");
      const handler = async function (evt) {
        try {
          await ensureSubscribedFromGesture();
        } catch (e) {
          console.error("subscribe handler error", e);
        }
      };
      if (el) el.addEventListener("click", handler);
      if (elm) elm.addEventListener("click", handler);
      const unsub = document.getElementById("pushUnsubscribeBtn");
      if (unsub) {
        refreshPushButton();
        unsub.addEventListener("click", async function (e) {
          e.preventDefault();
          try {
            const serverCount = await getServerSubCount();
            if (serverCount > 0) {
              await unsubscribeAllForUser();
              alert("notifikasi push dinonaktifkan");
            } else {
              const ok = await ensureSubscribedFromGesture();
              if (ok) alert("notifikasi push diaktifkan");
            }
          } catch (err) {
            console.error("toggle push button error", err);
            alert("Terjadi kesalahan. Cek console untuk detail.");
          } finally {
            setTimeout(refreshPushButton, 500);
          }
        });
      }
    } catch (e) {
      console.error("attachListeners error", e);
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", attachListeners);
  } else {
    attachListeners();
  }

  window.ensurePushSubscribed = ensureSubscribedFromGesture;
})();
