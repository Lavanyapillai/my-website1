// =====================================================
// admin/assets/admin.js — gets data from the API and fills the dashboard
// =====================================================

let currentStatus = 'all';   // which tab is open
let csrfToken = '';          // security code we get from the API
let flashTimer = null;

const filtersForm = document.getElementById('filters');
const tableWrap   = document.getElementById('table-wrap');

// ---------- 1. Make text safe before showing it ----------
function esc(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// ---------- 2. Show a success or error message ----------
function showFlash(message, type) {
    const box = document.getElementById('flash');
    box.className = 'flash ' + type;
    box.textContent = message;
    box.style.display = 'block';
    clearTimeout(flashTimer);
    flashTimer = setTimeout(() => { box.style.display = 'none'; }, 4000);
}

// ---------- 3. Ask the API for bookings ----------
async function loadBookings() {
    const params = new URLSearchParams({
        status: currentStatus,
        q:      filtersForm.elements.q.value.trim(),
        from:   filtersForm.elements.from.value,
        to:     filtersForm.elements.to.value
    });

    try {
        const response = await fetch('api/bookings.php?' + params.toString());

        if (response.status === 401) {          // not logged in
            window.location.href = 'login.php';
            return;
        }

        const data = await response.json();
        if (!data.success) {
            showFlash(data.message, 'error');
            return;
        }

        csrfToken = data.csrf;
        document.getElementById('logout-csrf').value = data.csrf;
        document.getElementById('admin-name').textContent = data.admin;

        showStats(data.stats);
        showTable(data.bookings);
    } catch (error) {
        showFlash('Could not load bookings. Is the PHP server running?', 'error');
    }
}

// ---------- 4. Fill the cards and tabs ----------
function showStats(stats) {
    ['total', 'pending', 'confirmed', 'cancelled', 'today'].forEach(key => {
        document.getElementById('stat-' + key).textContent = stats[key];
    });
    ['total', 'pending', 'confirmed', 'cancelled'].forEach(key => {
        document.getElementById('tab-' + key).textContent = stats[key];
    });
    document.querySelectorAll('.tab').forEach(tab => {
        tab.classList.toggle('active', tab.dataset.status === currentStatus);
    });
}

// ---------- 5. Make one action button ----------
function actionButton(label, cssClass, question, action, id, newStatus = '') {
    return `<button type="button" class="btn-sm ${cssClass}"
                data-action="${action}" data-id="${id}" data-status="${newStatus}"
                data-question="${esc(question)}">${label}</button>`;
}

function buttonsFor(b) {
    let html = '';
    if (b.status === 'pending') {
        html += actionButton('Confirm', 'btn-confirm', `Confirm booking #${b.id}?`, 'status', b.id, 'confirmed');
        html += actionButton('Cancel', 'btn-cancel', `Cancel booking #${b.id}?`, 'status', b.id, 'cancelled');
    } else if (b.status === 'confirmed') {
        html += actionButton('Cancel', 'btn-cancel', `Cancel booking #${b.id}?`, 'status', b.id, 'cancelled');
    } else if (b.status === 'cancelled') {
        html += actionButton('Restore', 'btn-restore', `Move booking #${b.id} back to pending?`, 'status', b.id, 'pending');
    }

    // Delete only cancelled or past bookings
    if (b.status === 'cancelled' || b.is_past) {
        html += actionButton('Delete', 'btn-delete', `Permanently delete booking #${b.id}? This cannot be undone.`, 'delete', b.id);
    }
    return html;
}

// ---------- 6. Fill the table ----------
function showTable(bookings) {
    document.getElementById('result-count').textContent = `Showing ${bookings.length} booking(s)`;

    if (bookings.length === 0) {
        tableWrap.innerHTML = '<p class="empty">No bookings match these filters.</p>';
        return;
    }

    const rows = bookings.map(b => `
        <tr>
            <td>${esc(b.code)}</td>
            <td>
                <div class="cust-name">${esc(b.name)}</div>
                <div class="small">${esc(b.email)}</div>
            </td>
            <td>${esc(b.phone)}</td>
            <td>${esc(b.date)}${b.is_past ? '<div class="small">Past</div>' : ''}</td>
            <td>${esc(b.time)}</td>
            <td>${esc(b.guests)}</td>
            <td>${esc(b.request)}</td>
            <td><span class="badge ${esc(b.status)}">${esc(b.status)}</span></td>
            <td class="small">${esc(b.booked_on)}</td>
            <td><div class="actions">${buttonsFor(b)}</div></td>
        </tr>`).join('');

    tableWrap.innerHTML = `
        <table>
            <tr>
                <th>#</th><th>Customer</th><th>Phone</th><th>Date</th><th>Time</th>
                <th>Guests</th><th>Special request</th><th>Status</th><th>Booked on</th><th>Actions</th>
            </tr>
            ${rows}
        </table>`;
}

// ---------- 7. When a button in the table is clicked ----------
tableWrap.addEventListener('click', async (event) => {
    const button = event.target.closest('button[data-action]');
    if (!button) return;
    if (!confirm(button.dataset.question)) return;

    const file = button.dataset.action === 'delete' ? 'api/delete.php' : 'api/update-status.php';
    button.disabled = true;

    try {
        const response = await fetch(file, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
            body: JSON.stringify({ id: Number(button.dataset.id), status: button.dataset.status })
        });

        if (response.status === 401) {
            window.location.href = 'login.php';
            return;
        }

        const data = await response.json();
        showFlash(data.message, data.success ? 'success' : 'error');
    } catch (error) {
        showFlash('Something went wrong. Please try again.', 'error');
    }

    loadBookings();   // refresh the table
});

// ---------- 8. Tabs, filters and clear ----------
document.querySelectorAll('.tab').forEach(tab => {
    tab.addEventListener('click', (event) => {
        event.preventDefault();
        currentStatus = tab.dataset.status;
        loadBookings();
    });
});

filtersForm.addEventListener('submit', (event) => {
    event.preventDefault();
    loadBookings();
});

document.getElementById('clear-filters').addEventListener('click', (event) => {
    event.preventDefault();
    filtersForm.reset();
    currentStatus = 'all';
    loadBookings();
});

// "To date" can't be before "From date"
filtersForm.elements.from.addEventListener('change', () => {
    filtersForm.elements.to.min = filtersForm.elements.from.value;
});

// ---------- 9. Load the data when the page opens ----------
loadBookings();