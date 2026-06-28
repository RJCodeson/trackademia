/* ta.js — Trackademia shared utilities */

// ── Auth ────────────────────────────────────────────────────
function getUser() {
  try {
    const raw = localStorage.getItem('ta_user');
    if (!raw) return null;
    const u = JSON.parse(raw);
    // Guard: must have id, name, role
    if (!u || !u.id || !u.name || !u.role) {
      localStorage.removeItem('ta_user');
      return null;
    }
    return u;
  } catch {
    localStorage.removeItem('ta_user');
    return null;
  }
}

function logout() {
  localStorage.removeItem('ta_user');
  // Use absolute path so it works from any subfolder
  window.location.href = '/pages/login.html';
}

// Call with no args to just check login.
// Call with role to also enforce role — but NEVER redirect in a loop.
// Uses a query param flag to detect if we already redirected once.
function requireAuth(role) {
  const u = getUser();

  if (!u) {
    // Not logged in — go to login only if not already there
    if (!window.location.pathname.includes('login.html')) {
      window.location.href = '/pages/login.html';
    }
    return null;
  }

  if (role && u.role !== role) {
    // Wrong role — redirect to correct dashboard only if not already there
    const target = u.role === 'professor'
      ? '/pages/prof-dashboard.html'
      : '/pages/stu-dashboard.html';
    if (!window.location.pathname.includes(target.split('/').pop())) {
      window.location.href = target;
    }
    return null;
  }

  return u;
}

// ── API helpers ─────────────────────────────────────────────
async function apiPost(url, data) {
  try {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    return res.json();
  } catch (e) {
    console.error('apiPost failed:', url, e);
    return { error: 'Network error' };
  }
}

async function apiDelete(url) {
  try {
    const res = await fetch(url, { method: 'DELETE' });
    return res.json();
  } catch (e) {
    return { error: 'Network error' };
  }
}

// ── Toast ───────────────────────────────────────────────────
function showToast(msg) {
  let t = document.getElementById('ta-toast');
  if (!t) {
    t = document.createElement('div');
    t.id = 'ta-toast';
    t.className = 'ta-toast';
    document.body.appendChild(t);
  }
  t.textContent = msg;
  t.classList.add('show');
  clearTimeout(t._timer);
  t._timer = setTimeout(() => t.classList.remove('show'), 3000);
}

// ── Analytics ───────────────────────────────────────────────
function getTrend(scores) {
  if (!scores || scores.length < 2) {
    return { label: 'Not enough data', cls: 'flat', arrow: '→' };
  }
  const n  = scores.length;
  const mx = (n - 1) / 2;
  const my = scores.reduce((a, b) => a + b, 0) / n;
  let num = 0, den = 0;
  scores.forEach((s, i) => {
    num += (i - mx) * (s - my);
    den += (i - mx) ** 2;
  });
  const slope = den ? num / den : 0;
  if (slope > 0.5)  return { label: 'Improving', cls: 'up',   arrow: '↑' };
  if (slope < -0.5) return { label: 'Declining', cls: 'down', arrow: '↓' };
  return               { label: 'Stable',     cls: 'flat', arrow: '→' };
}

function scoreClass(pct) {
  if (pct >= 90) return 'a';
  if (pct >= 80) return 'b';
  if (pct >= 70) return 'c';
  return 'f';
}

function scoreLetter(pct) {
  if (pct >= 90) return 'A';
  if (pct >= 80) return 'B';
  if (pct >= 70) return 'C';
  return 'F';
}

function avg(arr) {
  if (!arr || !arr.length) return 0;
  return arr.reduce((a, b) => a + b, 0) / arr.length;
}

// ── Ring builder ────────────────────────────────────────────
function buildRing(svgEl, pct, color, trackColor) {
  if (!svgEl) return;
  trackColor = trackColor || 'rgba(255,255,255,0.06)';
  const r    = 46, cx = 55, cy = 55;
  const circ = 2 * Math.PI * r;
  const dash = (Math.min(Math.max(+pct || 0, 0), 100) / 100) * circ;
  svgEl.innerHTML = `
    <circle cx="${cx}" cy="${cy}" r="${r}" fill="none"
      stroke="${trackColor}" stroke-width="9" stroke-linecap="round"/>
    <circle cx="${cx}" cy="${cy}" r="${r}" fill="none"
      stroke="${color}" stroke-width="9"
      stroke-dasharray="${dash.toFixed(2)} ${circ.toFixed(2)}"
      stroke-linecap="round"
      transform="rotate(-90 ${cx} ${cy})"/>`;
}

// ── Date helpers ────────────────────────────────────────────
function todayISO() {
  return new Date().toISOString().split('T')[0];
}

function formatDate(iso) {
  if (!iso) return '—';
  try {
    const d = new Date(iso + 'T00:00:00');
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  } catch { return iso; }
}

// ── Initials ────────────────────────────────────────────────
function initials(name) {
  if (!name) return '?';
  return name.split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
}

// ── Chart.js defaults ───────────────────────────────────────
function chartDefaults() {
  if (typeof Chart === 'undefined') return;
  Chart.defaults.color          = '#8A9BBF';
  Chart.defaults.font.family    = "'Inter', sans-serif";
  Chart.defaults.font.size      = 11;
}

function lineChartConfig(labels, data, color, label) {
  color = color || '#F5A623';
  label = label || 'Score %';
  // Build a safe rgba background from hex
  let bg = 'rgba(245,166,35,0.08)';
  try {
    const r = parseInt(color.slice(1,3),16);
    const g = parseInt(color.slice(3,5),16);
    const b = parseInt(color.slice(5,7),16);
    bg = `rgba(${r},${g},${b},0.08)`;
  } catch {}

  return {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label,
        data,
        borderColor: color,
        backgroundColor: bg,
        tension: 0.4,
        fill: true,
        pointBackgroundColor: (data || []).map(v =>
          v >= 90 ? '#00C896' : v >= 70 ? color : '#E8453C'),
        pointRadius: 4,
        pointHoverRadius: 6,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: {
          min: 0, max: 100,
          ticks: { callback: v => v + '%', color: '#556070', font: { size: 10 } },
          grid:  { color: 'rgba(255,255,255,0.04)' },
          border: { display: false }
        },
        x: {
          ticks: { color: '#556070', font: { size: 10 }, maxRotation: 0 },
          grid:  { display: false },
          border: { display: false }
        }
      }
    }
  };
}