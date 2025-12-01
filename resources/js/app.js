import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

// window.Echo.connector.pusher.connection.bind('connected', () => {
//     console.log('%cPUSHER 100% কানেক্টেড হয়েছে ভাই!!!', 'background:#28a745;color:white;font-size:18px;padding:10px;');
// });

// window.Echo.connector.pusher.connection.bind('error', (err) => {
//     console.log('%cPUSHER কানেক্ট হয় নাই', 'background:#dc3545;color:white;font-size:18px;padding:10px;', err);
// });

// window.Echo.private("admin", function () {
//     listen("admin.order", function (e) {
//         console.log(e);
//     });
// });

$(document).ready(function () {
    const notificationsound = new Audio("/upload/audio/order-sound.mp3");
    window.Echo.private("admin").listen(".order", (e) => {
        let cleanDate = e.order.created_at.split(".")[0] + "Z";
        let timeAgo = moment(cleanDate).fromNow();

        $("#notification_holder")
            .prepend(`<a href="#" class="dropdown-item dropdown-item-unread">
                                  <div class="dropdown-item-icon bg-primary text-white">
                                      <i class="fas fa-code"></i>
                                  </div>
                                  <div class="dropdown-item-desc">
                                      ${e.order.invoice_id} - ${e.order.message}
                                      <div class="time text-primary">${timeAgo}</div>
                                  </div>
                              </a>`);

        notificationsound.currentTime = 0;
        notificationsound.play();
    });
});
