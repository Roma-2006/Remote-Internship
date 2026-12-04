async function postJSON(path, body = null) {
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

let applyPostId = null;
const applyModal = document.getElementById('apply-modal');
const applyForm  = document.getElementById('apply-form');
const applyError = document.getElementById('apply-error');

document.addEventListener('click', async (e) => {

    /* SAVE / UNSAVE */
    const saveBtn = e.target.closest('.save-btn');
    if (saveBtn) {
        saveBtn.disabled = true;
        const data = await postJSON('candidate/toggleSave/' + saveBtn.dataset.id);
        saveBtn.disabled = false;

        if (!data.success) { alert(data.message || 'Error'); return; }

        if (saveBtn.dataset.remove && !data.saved) {
            const card = saveBtn.closest('[data-card]');
            const grid = card.parentElement;
            card.remove();
            if (!grid.children.length) grid.innerHTML = '<p class="text-gray-500">No saved posts.</p>';
            return;
        }

        saveBtn.textContent = data.saved ? 'Saved ✓' : 'Save';
        saveBtn.classList.toggle('bg-blue-600', data.saved);
        saveBtn.classList.toggle('text-white', data.saved);
        saveBtn.classList.toggle('border-blue-600', data.saved);
        saveBtn.classList.toggle('border-gray-300', !data.saved);
        return;
    }

    /* OPEN APPLY MODAL */
    const applyBtn = e.target.closest('.apply-btn');
    if (applyBtn && applyModal) {
        applyPostId = applyBtn.dataset.id;
        applyForm.reset();
        applyError.classList.add('hidden');
        applyModal.classList.remove('hidden');
    }
});

if (applyModal) {
    document.getElementById('apply-cancel').addEventListener('click', () => applyModal.classList.add('hidden'));

    applyForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = applyForm.querySelector('button[type="submit"]');
        btn.disabled = true;

        const data = await postJSON('candidate/submitApplication/' + applyPostId, new FormData(applyForm));
        btn.disabled = false;

        if (!data.success) {
            applyError.textContent = data.message || 'Error';
            applyError.classList.remove('hidden');
            if (data.message && data.message.includes('already')) markApplied();
            return;
        }

        markApplied();
        applyModal.classList.add('hidden');
    });
}

function markApplied() {
    const b = document.querySelector('.apply-btn[data-id="' + applyPostId + '"]');
    if (b) { b.textContent = 'Applied ✓'; b.disabled = true; }
}