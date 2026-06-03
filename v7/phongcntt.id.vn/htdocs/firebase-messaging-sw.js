importScripts('https://www.gstatic.com/firebasejs/9.0.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.0.0/firebase-messaging-compat.js');

firebase.initializeApp({
  apiKey: "AIzaSyC45n1SqRE2X5HCKBtc68YX6v6Ukuwopt8",
  authDomain: "cntt-a8030.firebaseapp.com",
  projectId: "cntt-a8030",
  storageBucket: "cntt-a8030.firebasestorage.app",
  messagingSenderId: "756667153851",
  appId: "1:756667153851:web:f4da199018b023cd09989e"
});

const messaging = firebase.messaging();

// Lắng nghe thông báo khi tắt web
messaging.onBackgroundMessage(function(payload) {
  const notificationTitle = payload.notification?.title || "Phòng CNTT - Thông Báo";
  
  const notificationOptions = {
    body: payload.notification?.body || "Bạn có nội dung thông báo mới.",
    // Đảm bảo icon luôn là logo bệnh viện, không bị trắng
    icon: 'https://phongcntt.id.vn/favicon.png',
    badge: 'https://phongcntt.id.vn/favicon.png',
    data: {
       // Nhận link do Admin gửi xuống
       click_url: payload.data?.click_url || "https://phongcntt.id.vn/"
    }
  };

  self.registration.showNotification(notificationTitle, notificationOptions);
});

// Sự kiện click vào thông báo để mở web
self.addEventListener('notificationclick', function(event) {
  event.notification.close(); // Đóng thông báo
  const urlToOpen = event.notification.data?.click_url || "https://phongcntt.id.vn/";
  
  // Yêu cầu thiết bị mở trình duyệt với link tương ứng
  event.waitUntil(
    clients.openWindow(urlToOpen)
  );
});