document.addEventListener("DOMContentLoaded", () => {
  const tabBtns = document.querySelectorAll('.tab-btn');
  const panels = {
    unresolved: document.getElementById('tab-unresolved'),
    resolved: document.getElementById('tab-resolved')
  };

  function showTab(name) {
    tabBtns.forEach(b => b.classList.toggle('active', b.dataset.tab === name));
    Object.keys(panels).forEach(k => {
      panels[k].style.display = (k === name) ? '' : 'none';
    });
  }

  tabBtns.forEach(btn => btn.addEventListener('click', () => showTab(btn.dataset.tab)));

  // inicializace podle hashe
  const h = (location.hash || '').replace('#', '');
  if (h === 'resolved') showTab('resolved'); else showTab('unresolved');

  // Ajax reply handling: přesun položky mezi seznamy po úspěšné odpovědi
  const replyForms = document.querySelectorAll('.reply-form');
  replyForms.forEach(form => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const fd = new FormData(form);
      const messageId = form.dataset.messageId;

      if (!fd.get('reply_text') || fd.get('reply_text').toString().trim() === '') {
        alert('Napište prosím odpověď.');
        return;
      }

      fetch(form.action, {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      }).then(r => r.json())
        .then(data => {
          if (!data || !data.success) {
            alert('Nepodařilo se odeslat odpověď.');
            return;
          }

          const updated = data.message;
          const article = document.querySelector(`.message-item[data-id="${messageId}"]`);
          if (!article) return;

          // odebrat reply box
          const replyBox = article.querySelector('.reply-box');
          if (replyBox) replyBox.remove();

          // přidat odpověď a datum
          const meta = article.querySelector('.message-meta');
          const replyDiv = document.createElement('div');
          replyDiv.className = 'muted';
          replyDiv.innerHTML = `<strong>Odpověď:</strong><br>${escapeHtml(updated.reply_text).replace(/\n/g, '<br>')}`;
          meta.appendChild(replyDiv);

          const whenDiv = document.createElement('div');
          whenDiv.className = 'muted';
          whenDiv.innerHTML = `<strong>Vyřízeno:</strong> ${formatCzDateFromServer(updated.reply_sent_at)}`;
          meta.appendChild(whenDiv);

          article.classList.add('resolved');

          // přesun do vyřízených (prepend)
          const resolvedList = document.getElementById('list-resolved');
          if (resolvedList) resolvedList.prepend(article);

          // aktualizuj počty
          const cntUn = document.getElementById('count-unresolved');
          const cntRes = document.getElementById('count-resolved');
          if (cntUn) cntUn.textContent = Math.max(0, parseInt(cntUn.textContent || '0', 10) - 1);
          if (cntRes) cntRes.textContent = (parseInt(cntRes.textContent || '0', 10) + 1);

          // přepni na vyřízené
          showTab('resolved');
        }).catch(() => {
          alert('Chyba sítě při odesílání odpovědi.');
        });
    });
  });

  function escapeHtml(s) {
    if (!s) return '';
    return s.replace(/[&<>"'\/]/g, function (c) {
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#47;'}[c];
    });
  }

  function formatCzDateFromServer(ts) {
    if (!ts) return '';
    const parts = ts.split(' ');
    if (parts.length < 2) return ts;
    const d = parts[0].split('-');
    const t = parts[1].slice(0,5);
    if (d.length !== 3) return ts;
    return `${d[2]}.${d[1]}.${d[0]} ${t}`;
  }
});