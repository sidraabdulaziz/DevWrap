document.addEventListener('DOMContentLoaded', () => {
  window.openModal = id => document.getElementById(id)?.classList.add('show');
  window.closeModal = id => document.getElementById(id)?.classList.remove('show');

  document.querySelectorAll('.modal-overlay').forEach(o => {
    o.addEventListener('click', e => { if (e.target === o) o.classList.remove('show'); });
  });

  document.querySelectorAll('.approve-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const row = btn.closest('tr');
      const st = row?.querySelector('.status');
      if (st) { st.className = 'status approved'; st.textContent = 'Approved'; }
      btn.closest('.action-btns').innerHTML = '<span style="color:#059669;font-size:0.82rem;font-weight:600">✓ Verified</span>';
      showAdminToast('Order approved! Download access granted.', 'success');
    });
  });

  document.querySelectorAll('.reject-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const row = btn.closest('tr');
      const st = row?.querySelector('.status');
      if (st) { st.className = 'status rejected'; st.textContent = 'Rejected'; }
      btn.closest('.action-btns').innerHTML = '<span style="color:#dc2626;font-size:0.82rem;font-weight:600">✕ Rejected</span>';
      showAdminToast('Order rejected.', 'error');
    });
  });

  document.querySelectorAll('.delete-user-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      if (confirm('Delete this user permanently?')) {
        btn.closest('tr')?.remove();
        showAdminToast('User deleted.', 'success');
      }
    });
  });

  document.getElementById('add-product-form')?.addEventListener('submit', e => {
    e.preventDefault();
    closeModal('add-product-modal');
    showAdminToast('Product added successfully!', 'success');
    e.target.reset();
  });

  document.getElementById('settings-form')?.addEventListener('submit', e => {
    e.preventDefault();
    showAdminToast('Settings saved!', 'success');
  });

  window.showAdminToast = (msg, type = 'success') => {
    document.querySelector('.toast')?.remove();
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span>${type === 'success' ? '✓' : '✕'}</span><span>${msg}</span>`;
    document.body.appendChild(t);
    setTimeout(() => t.classList.add('show'), 40);
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 250); }, 2800);
  };
});
