document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.mobile-toggle');
  const links = document.querySelector('.nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', () => {
      const open = links.style.display === 'flex';
      links.style.display = open ? 'none' : 'flex';
      if (!open) {
        links.style.cssText = 'display:flex;flex-direction:column;position:absolute;top:60px;left:0;right:0;background:white;padding:16px;border-bottom:1px solid #e2e8f0;box-shadow:0 8px 20px rgba(0,0,0,0.08);z-index:999;';
      }
    });
  }

  document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const text = btn.dataset.copy || '';
      navigator.clipboard.writeText(text).then(() => {
        const t = btn.textContent;
        btn.textContent = 'Copied!';
        setTimeout(() => btn.textContent = t, 1400);
        showToast('Copied!', 'success');
      });
    });
  });

  const fileInput = document.getElementById('receipt-upload');
  const fileArea = document.querySelector('.file-upload');
  if (fileInput && fileArea) {
    fileInput.addEventListener('change', e => {
      const f = e.target.files[0];
      if (f) {
        fileArea.innerHTML = `<div class="icon">📄</div><p><strong>${f.name}</strong></p><p style="font-size:0.8rem;margin-top:4px">${(f.size/1024).toFixed(1)} KB</p>`;
      }
    });
  }

  document.querySelectorAll('.filter-btn').forEach(b => {
    b.addEventListener('click', () => {
      b.parentElement.querySelectorAll('.filter-btn').forEach(x => x.classList.remove('active'));
      b.classList.add('active');
    });
  });

  document.querySelectorAll('.faq-q').forEach(q => {
    q.addEventListener('click', () => q.parentElement.classList.toggle('open'));
  });

  window.showToast = (msg, type = 'success') => {
    document.querySelector('.toast')?.remove();
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span>${type === 'success' ? '✓' : '✕'}</span><span>${msg}</span>`;
    document.body.appendChild(t);
    setTimeout(() => t.classList.add('show'), 40);
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 250); }, 2800);
  };
});
