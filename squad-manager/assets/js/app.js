console.log('app.js loaded');

async function postJson(url, payload) {
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload),
  });

  const data = await res.json();
  if (!data.ok) {
    throw new Error(data.error || 'Request failed');
  }
  return data;
}

function showToast(message, type = 'success') {
  const area = document.getElementById('toastArea');
  if (!area) return;

  const el = document.createElement('div');
  el.className = `alert alert-${type} py-2 my-2`;
  el.textContent = message;
  area.prepend(el);

  setTimeout(() => el.remove(), 2500);
}

document.addEventListener('click', async (e) => {
  const btn = e.target.closest('[data-action]');
  if (!btn) return;

  e.preventDefault();
  const action = btn.getAttribute('data-action');

  if (action === 'moveTeam') {
    const playerId = Number(btn.getAttribute('data-player-id'));
    const team = btn.getAttribute('data-team');

    try {
      await postJson(`${window.APP.baseUrl}/pages/api.php`, { action, playerId, team });
      showToast('Updated team assignment.');
      window.location.reload();
    } catch (err) {
      showToast(err.message, 'danger');
    }
  }

  if (action === 'deletePlayer') {
    const playerId = Number(btn.getAttribute('data-player-id'));
    const ok = confirm('Delete this player? This cannot be undone.');
    if (!ok) return;

    try {
      await postJson(`${window.APP.baseUrl}/pages/api.php`, { action, playerId });
      showToast('Player deleted.');
      setTimeout(() => {
        if (window.location.pathname.includes('/player.php')) {
          window.location.href = `${window.APP.baseUrl}/pages/squad.php?team=main`;
        } else {
          window.location.reload();
        }
      }, 300);
    } catch (err) {
      showToast(err.message, 'danger');
    }
  }
});
