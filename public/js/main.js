

const modal = document.getElementById('edit-modal');
const form  = document.getElementById('edit-form');
const errBox = document.getElementById('edit-errors');

function openModal(card) {
    document.getElementById('edit-id').value     = card.dataset.id;
    document.getElementById('edit-title').value  = card.dataset.title;
    document.getElementById('edit-gig').value    = card.dataset.gig;
    document.getElementById('edit-budget').value = card.dataset.budget;
    document.getElementById('edit-desc').value   = card.dataset.description;
    errBox.classList.add('hidden');
    modal.classList.remove('hidden');
}
function closeModal() { modal.classList.add('hidden'); }

document.getElementById('edit-cancel').addEventListener('click', closeModal);

document.addEventListener('click', async (e) => {
    const card = e.target.closest('article[data-id]');
    if (!card) return;

    // EDIT: افتح الـ modal
    if (e.target.closest('.edit-btn')) {
        openModal(card);
        return;
    }

    // DELETE
    if (e.target.closest('.delete-btn')) {
        if (!confirm('Delete this post?')) return;

        try {
            const res  = await fetch(API + 'deletePost/' + card.dataset.id, { method: 'POST' });
            const data = await res.json();

            if (data.success) {
                card.remove();
            } else {
                alert(data.message || 'Could not delete.');
            }
        } catch (err) {
            alert('Network error.');
        }
    }
});

// SAVE EDIT
form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('edit-id').value;

    try {
        const res  = await fetch(API + 'updatePost/' + id, {
            method: 'POST',
            body: new FormData(form)
        });
        const data = await res.json();

        if (!data.success) {
            errBox.innerHTML = (data.errors || ['Something went wrong.']).map(m => `<div>${escapeHtml(m)}</div>`).join('');
            errBox.classList.remove('hidden');
            return;
        }

        // حدّث الكارت في الصفحة من غير reload
        const p    = data.post;
        const card = document.getElementById('post-' + p.id);
        card.dataset.title       = p.title;
        card.dataset.gig         = p.gig_type;
        card.dataset.budget      = p.budget;
        card.dataset.description = p.description;
        card.querySelector('.post-title').textContent  = p.title;
        card.querySelector('.post-gig').textContent    = p.gig_type === 'hourly' ? 'Hourly' : 'Fixed';
        card.querySelector('.post-budget').textContent = '$' + p.budget;
        card.querySelector('.post-desc').textContent   = p.description;

        closeModal();
    } catch (err) {
        alert('Network error.');
    }
});

function escapeHtml(s) {
    const d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
}
