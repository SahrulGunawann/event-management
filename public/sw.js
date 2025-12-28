self.addEventListener("install", function (event) {
  self.skipWaiting();
});

self.addEventListener("activate", function (event) {
  event.waitUntil(self.clients.claim());
});

self.addEventListener("push", function (event) {
  let data = {};
  try {
    if (event.data) data = event.data.json();
  } catch (e) {
    try {
      data = { body: event.data.text() };
    } catch (ee) {
      data = {};
    }
  }
  const title = data.title || "Notification";
  const options = {
    body: data.body || "",
    data: data || {},
    icon: data.icon || "assets/images/default-avatar.png",
    tag: data.tag || undefined,
    vibrate: data.vibrate || [100, 50, 100],
  };
  event.waitUntil(
    (async () => {
      try {
        return await self.registration.showNotification(title, options);
      } catch (err) {
        console.error("[sw] showNotification error", err);
      }
    })()
  );
});

self.addEventListener("notificationclick", function (event) {
  event.notification.close();
  const urlToOpen =
    (event.notification &&
      event.notification.data &&
      event.notification.data.url) ||
    "dashboard.php";
  event.waitUntil(
    (async function () {
      const allClients = await clients.matchAll({
        type: "window",
        includeUncontrolled: true,
      });
      for (const client of allClients) {
        try {
          const clientUrl = new URL(client.url, self.location.origin).pathname;
          if (clientUrl === "/" || clientUrl.indexOf("dashboard") !== -1) {
            client.focus();
            client.postMessage({
              type: "notification-click",
              data: event.notification.data,
            });
            return;
          }
        } catch (e) {}
      }
      return clients.openWindow(urlToOpen);
    })()
  );
});

self.addEventListener("pushsubscriptionchange", function (event) {});
