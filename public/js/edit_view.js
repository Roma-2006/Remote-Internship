const modal     = document.getElementById('user-modal');
const editModal = document.getElementById('edit-user-modal');
const editForm  = document.getElementById('edit-user-form');

const set = (id, v) => document.getElementById(id).textContent = v || '-';

/* ألوان الأدوار */
const roleStyles = {
    admin:     'bg-purple-100 text-purple-600',
    company:   'bg-green-100 text-green-600',
    candidate: 'bg-blue-100 text-blue-600'
};

function setRoleBadge(row, role) {
    const el = row.querySelector('.u-role');
    if (!el) return;
    el.textContent = role;
    el.className = 'u-role px-3 py-1 rounded-full text-xs font-medium ' +
                   (roleStyles[role] || 'bg-gray-100 text-gray-600');
}

function setCell(row, sel, value) {
    const el = row.querySelector(sel);
    if (el) el.textContent = value;
}

/* ===== VIEW USER ===== */
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.view-user-btn');
    if (!btn) return;

    try {
        const res  = await fetch(APP_URL + 'admin/viewUser/' + btn.dataset.id, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();

        if (!data.success) { alert(data.message || 'Error'); return; }

        const u = data.user;
        set('um-name', u.first_name + ' ' + u.last_name);
        set('um-role', u.role);
        set('um-username', u.username);
        set('um-email', u.email);
        set('um-phone', u.phone);
        set('um-created', (u.created_at || '').split(' ')[0]);
        document.getElementById('um-img').src =
            APP_URL + (u.profile_image || 'uploads/img/default.png');

        modal.classList.remove('hidden');
    } catch (err) {
        alert('Network error.');
    }
});

document.getElementById('um-close').addEventListener('click', () => modal.classList.add('hidden'));
modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.add('hidden'); });

/* ===== EDIT USER: فتح الـ modal ===== */
document.addEventListener('click', (e) => {
    const btn = e.target.closest('.edit-user-btn');
    if (!btn) return;
    const row = btn.closest('tr');

    editForm.reset();
    editForm.querySelectorAll('.err').forEach(p => p.textContent = '');

    document.getElementById('eu-id').value       = row.dataset.id;
    document.getElementById('eu-fname').value    = row.dataset.fname;
    document.getElementById('eu-lname').value    = row.dataset.lname;
    document.getElementById('eu-username').value = row.dataset.username;
    document.getElementById('eu-email').value    = row.dataset.email;
    document.getElementById('eu-phone').value    = row.dataset.phone;
    document.getElementById('eu-role').value     = row.dataset.role;

    editModal.classList.remove('hidden');
});

document.getElementById('eu-cancel').addEventListener('click', () => editModal.classList.add('hidden'));

/* ===== EDIT USER: حفظ ===== */
editForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    editForm.querySelectorAll('.err').forEach(p => p.textContent = '');

    const id  = document.getElementById('eu-id').value;
    const btn = editForm.querySelector('button[type="submit"]');
    btn.disabled = true;

    try {
        const res  = await fetch(APP_URL + 'admin/updateUser/' + id, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(editForm)
        });
        const text = await res.text();
        let data;
        try { data = JSON.parse(text); }
        catch { console.error('Non-JSON response:', text); alert('Server error.'); return; }

        if (!data.success) {
            for (const [field, msg] of Object.entries(data.errors || {})) {
                const el = editForm.querySelector('.err[data-for="' + field + '"]')
                        || document.getElementById('eu-general');
                el.textContent = msg;
            }
            return;
        }

        const u     = data.user;
        const row   = document.getElementById('user-' + u.id);
        const names = u.name.split(' ');

        row.dataset.fname    = names[0];
        row.dataset.lname    = names.slice(1).join(' ');
        row.dataset.username = u.username;
        row.dataset.email    = u.email;
        row.dataset.phone    = u.phone;
        row.dataset.role     = u.role;

        setCell(row, '.u-name',     u.name);
        setCell(row, '.u-username', u.username);
        setCell(row, '.u-email',    u.email);
        setCell(row, '.u-phone',    u.phone);
        setRoleBadge(row, u.role);

        editModal.classList.add('hidden');
    } catch (err) {
        console.error(err);
        alert('Error: ' + err.message);
    } finally {
        btn.disabled = false;
    }
});