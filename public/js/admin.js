const adminModal  = document.getElementById('admin-modal');
const adminForm   = document.getElementById('admin-form');
const adminErrors = document.getElementById('admin-errors');

async function adminPost(path, body = null) {
    try {
        const res  = await fetch(APP_URL + path, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body
        });
        const text = await res.text();
        try { return JSON.parse(text); }
        catch { console.error('Non-JSON response:', text); return { success: false, message: 'Server error.' }; }
    } catch {
        return { success: false, message: 'Network error.' };
    }
}

function escapeHtml(s) {
    const d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
}

document.addEventListener('click', async (e) => {
    const card = e.target.closest('article[data-id]');
    if (!card) return;

    /* EDIT: افتح الـ modal */
    if (e.target.closest('.admin-edit-btn')) {
        document.getElementById('admin-id').value     = card.dataset.id;
        document.getElementById('admin-title').value  = card.dataset.title;
        document.getElementById('admin-gig').value    = card.dataset.gig;
        document.getElementById('admin-budget').value = card.dataset.budget;
        document.getElementById('admin-desc').value   = card.dataset.description;
        adminErrors.classList.add('hidden');
        adminModal.classList.remove('hidden');
        return;
    }

    /* DELETE */
    if (e.target.closest('.admin-delete-btn')) {
        if (!confirm('Delete this post?')) return;

        const data = await adminPost('admin/deletePost/' + card.dataset.id);
        if (data.success) {
            card.remove();
        } else {
            alert(data.message || 'Could not delete.');
        }
    }
});

if (adminModal) {
    document.getElementById('admin-cancel').addEventListener('click', () => adminModal.classList.add('hidden'));

    adminForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id  = document.getElementById('admin-id').value;
        const btn = adminForm.querySelector('button[type="submit"]');
        btn.disabled = true;

        const data = await adminPost('admin/updatePost/' + id, new FormData(adminForm));
        btn.disabled = false;

        if (!data.success) {
            const msgs = data.errors || [data.message || 'Something went wrong.'];
            adminErrors.innerHTML = msgs.map(m => '<div>' + escapeHtml(m) + '</div>').join('');
            adminErrors.classList.remove('hidden');
            return;
        }

        /* حدّث الكارت من غير reload */
        const p    = data.post;
        const card = document.getElementById('post-' + p.id);
        card.dataset.title       = p.title;
        card.dataset.gig         = p.gig_type;
        card.dataset.budget      = p.budget;
        card.dataset.description = p.description;

        card.querySelector('.post-title').textContent = p.title;
        card.querySelector('.post-desc').textContent  = p.description;

        const gig = card.querySelector('.post-gig');
        gig.textContent = p.gig_type === 'hourly' ? 'Hourly' : 'Fixed';
        gig.className   = 'post-gig px-2 py-0.5 rounded-full text-xs font-medium ' +
            (p.gig_type === 'hourly' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800');

        card.querySelector('.post-budget').textContent =
            '$' + p.budget + (p.gig_type === 'hourly' ? '/hr' : '');

        adminModal.classList.add('hidden');
    });
}