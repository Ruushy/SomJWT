// SomJWT Academy — app.js
document.querySelectorAll('.cb-copy').forEach(btn => {
  btn.addEventListener('click', () => {
    const code = btn.closest('.cb').querySelector('code').innerText;
    navigator.clipboard.writeText(code).then(() => {
      const old = btn.textContent;
      btn.textContent = '✓ Copied!';
      setTimeout(() => btn.textContent = old, 1500);
    });
  });
});

function submitTask(room_id, task_num, step) {
  const input = document.getElementById('task-answer-' + step);
  const btn   = document.getElementById('task-btn-' + step);
  const fb    = document.getElementById('task-feedback-' + step);
  if (!input || !input.value.trim()) return;
  if (btn) { btn.disabled = true; btn.textContent = '...'; }
  fetch(window.location.origin + '/ajax/check_task.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({room_id, task_num, answer: input.value.trim(), step})
  }).then(r=>r.json()).then(data => {
    if (data.correct) {
      if (fb) { fb.className='alert alert-success'; fb.textContent='✅ '+(data.msg||'Saxan!'); }
      setTimeout(()=>window.location.href='?step='+data.next_step, 900);
    } else if (data.locked) {
      if (fb) { fb.className='alert alert-warn'; fb.textContent='🔒 '+data.msg; }
      if (btn) { btn.disabled=false; btn.textContent='Hubi →'; }
    } else {
      if (fb) { fb.className='alert alert-error'; fb.textContent='❌ '+(data.msg||'Khaldan!'); }
      input.focus();
      if (btn) { btn.disabled=false; btn.textContent='Hubi →'; }
    }
  }).catch(()=>{ if(btn){btn.disabled=false;btn.textContent='Hubi →';} });
}

function submitFlag(room_id) {
  const input = document.getElementById('flag-input');
  const btn   = document.getElementById('flag-btn');
  const fb    = document.getElementById('flag-feedback');
  if (!input || !input.value.trim()) return;
  if (btn) { btn.disabled=true; btn.textContent='...'; }
  fetch(window.location.origin + '/ajax/submit_flag.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({room_id, flag: input.value.trim()})
  }).then(r=>r.json()).then(data => {
    if (data.correct) {
      if (fb) { fb.className='alert alert-success'; fb.innerHTML='🚩 <b>Hambalyo!</b> +'+data.xp+' XP 🎉'; }
      setTimeout(()=>window.location.reload(), 1600);
    } else if (data.locked) {
      if (fb) { fb.className='alert alert-warn'; fb.textContent='🔒 '+data.msg; }
      if (btn) { btn.disabled=false; btn.textContent='🚩 Submit Flag'; }
    } else {
      if (fb) { fb.className='alert alert-error'; fb.textContent='❌ '+(data.msg||'Flag khaldan!'); }
      input.focus();
      if (btn) { btn.disabled=false; btn.textContent='🚩 Submit Flag'; }
    }
  }).catch(()=>{ if(btn){btn.disabled=false;btn.textContent='🚩 Submit Flag';} });
}

function resetRoom(room_id) {
  if (!confirm('Room-kan dib u bilaabi rabtaa?\nProgress + XP waa la jaraa.')) return;
  fetch(window.location.origin + '/ajax/reset_room.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({room_id})
  }).then(r=>r.json()).then(d => {
    if (d.ok) window.location.href='?step=0';
    else alert('Reset failed: '+(d.msg||'error'));
  });
}
