// Notification sound
const notificationSound = new Audio('notification.mp3');

// Store the last seen IDs
let lastSeenOrderId = 0;
let lastSeenFeedbackId = 0;

function checkForNewUpdates() {
    fetch('admin/get_updates.php')
        .then(response => response.json())
        .then(data => {
            // Check for new orders
            if (data.orders.length > 0) {
                const latestOrderId = data.orders[0].id;
                if (lastSeenOrderId > 0 && latestOrderId > lastSeenOrderId) {
                    notificationSound.play();
                    showNotification('New Order', 'You have a new order!');
                }
                lastSeenOrderId = latestOrderId;
            }

            // Check for new feedback
            if (data.feedback.length > 0) {
                const latestFeedbackId = data.feedback[0].id;
                if (lastSeenFeedbackId > 0 && latestFeedbackId > lastSeenFeedbackId) {
                    notificationSound.play();
                    showNotification('New Feedback', 'You have received new feedback!');
                }
                lastSeenFeedbackId = latestFeedbackId;
            }

            // Update the dashboard content
            updateDashboardContent(data);
        })
        .catch(error => console.error('Error checking for updates:', error));
}

function showNotification(title, message) {
    if (Notification.permission === "granted") {
        new Notification(title, { body: message });
    } else if (Notification.permission !== "denied") {
        Notification.requestPermission().then(permission => {
            if (permission === "granted") {
                new Notification(title, { body: message });
            }
        });
    }
}

function updateDashboardContent(data) {
    // Update orders table
    const ordersTable = document.getElementById('ordersTable').getElementsByTagName('tbody')[0];
    if (data.orders.length > 0) {
        let ordersHtml = '';
        data.orders.forEach(order => {
            ordersHtml += `
                <tr>
                    <td>#${order.id}</td>
                    <td>${order.customer}</td>
                    <td>${order.date}</td>
                    <td>${order.items}</td>
                    <td>Rp ${order.amount}</td>
                    <td>
                        <span class="order-status status-${order.status.toLowerCase()}">
                            ${order.status}
                        </span>
                    </td>
                    <td>
                        <button class="btn" onclick="viewOrderDetails(${order.id})">View Details</button>
                        <select onchange="updateOrderStatus(${order.id}, this.value)" class="form-control">
                            <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Pending</option>
                            <option value="processing" ${order.status === 'processing' ? 'selected' : ''}>Processing</option>
                            <option value="completed" ${order.status === 'completed' ? 'selected' : ''}>Completed</option>
                            <option value="cancelled" ${order.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                        </select>
                    </td>
                </tr>
            `;
        });
        ordersTable.innerHTML = ordersHtml;
    }

    // Update feedback table
    const feedbackTable = document.getElementById('feedbackTable').getElementsByTagName('tbody')[0];
    if (data.feedback.length > 0) {
        let feedbackHtml = '';
        data.feedback.forEach(item => {
            feedbackHtml += `
                <tr>
                    <td>${item.date}</td>
                    <td>${item.name}</td>
                    <td>${item.email}</td>
                    <td>${item.message}</td>
                </tr>
            `;
        });
        feedbackTable.innerHTML = feedbackHtml;
    }
}

// Initialize notifications
if ("Notification" in window) {
    Notification.requestPermission();
}

// Check for updates every 5 seconds
setInterval(checkForNewUpdates, 5000);

// Initial check
checkForNewUpdates();
