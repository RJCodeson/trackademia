/* ─────────────────────────────────────────────────────────────
   ta.js — Trackademia · Full demo mode (no backend needed)
   ───────────────────────────────────────────────────────────── */

const DEMO_MODE = true;

// ── Mock data ────────────────────────────────────────────────

const MOCK_STUDENT = { id: 1, name: 'Maria Santos', role: 'student' };
const MOCK_PROFESSOR = { id: 2, name: 'Dr. Reyes', role: 'professor' };

const MOCK_GRADES = [
  { id:1, course_name:'Calculus I',  assignment_name:'Quiz 1',     type:'quiz',     score:72,  max_score:100, pct:72.0, grade_date:'2025-01-15', notes:'Struggled with limits' },
  { id:2, course_name:'Physics I',   assignment_name:'Lab Report',  type:'project',  score:88,  max_score:100, pct:88.0, grade_date:'2025-01-22', notes:'Good lab work' },
  { id:3, course_name:'Calculus I',  assignment_name:'Midterm',     type:'exam',     score:79,  max_score:100, pct:79.0, grade_date:'2025-02-10', notes:'' },
  { id:4, course_name:'English 101', assignment_name:'Essay 1',     type:'homework', score:84,  max_score:100, pct:84.0, grade_date:'2025-02-18', notes:'Good structure' },
  { id:5, course_name:'Physics I',   assignment_name:'Midterm',     type:'exam',     score:81,  max_score:100, pct:81.0, grade_date:'2025-03-01', notes:'' },
  { id:6, course_name:'Calculus I',  assignment_name:'Quiz 2',      type:'quiz',     score:85,  max_score:100, pct:85.0, grade_date:'2025-03-12', notes:'Better on derivatives' },
  { id:7, course_name:'English 101', assignment_name:'Essay 2',     type:'homework', score:89,  max_score:100, pct:89.0, grade_date:'2025-03-20', notes:'' },
  { id:8, course_name:'Physics I',   assignment_name:'Quiz 1',      type:'quiz',     score:91,  max_score:100, pct:91.0, grade_date:'2025-04-02', notes:'Strong quiz' },
  { id:9, course_name:'Calculus I',  assignment_name:'Final Exam',  type:'exam',     score:93,  max_score:100, pct:93.0, grade_date:'2025-04-20', notes:'Really happy with this' },
  { id:10, course_name:'Physics I',  assignment_name:'Final Exam',  type:'exam',     score:95,  max_score:100, pct:95.0, grade_date:'2025-05-05', notes:'Best score yet' },
];

const MOCK_HABITS = [
  { id:1, name:'Flashcard review',   icon:'📚', done_today:true,  streak:7,  log_count:21, last_7:[1,1,1,0,1,1,1], effectiveness:84 },
  { id:2, name:'Practice problems',  icon:'✍️', done_today:false, streak:3,  log_count:14, last_7:[0,1,0,1,1,1,0], effectiveness:76 },
  { id:3, name:'Read textbook',      icon:'📖', done_today:true,  streak:2,  log_count:9,  last_7:[0,0,1,0,1,0,1], effectiveness:52 },
  { id:4, name:'Study group',        icon:'🤝', done_today:false, streak:1,  log_count:6,  last_7:[0,1,0,0,0,1,0], effectiveness:38 },
];

const MOCK_CLASSES = [
  { id:1, class_name:'Calculus I',  class_code:'MATH101' },
  { id:2, class_name:'Physics I',   class_code:'PHYS101' },
  { id:3, class_name:'English 101', class_code:'ENG101'  },
];

const MOCK_STUDENTS = {
  1: [ // Calculus I
    { id:1, student_name:'Ana Reyes',    avg:94.2, count:5, scores:[88,92,95,97,99] },
    { id:2, student_name:'Ben Cruz',     avg:81.4, count:5, scores:[75,79,82,84,87] },
    { id:3, student_name:'Carla Diaz',   avg:73.6, count:5, scores:[70,68,72,78,80] },
    { id:4, student_name:'David Tan',    avg:61.8, count:5, scores:[65,58,60,63,62] },
    { id:5, student_name:'Elena Santos', avg:89.0, count:5, scores:[85,87,90,91,92] },
    { id:6, student_name:'Felix Lim',    avg:77.4, count:5, scores:[72,75,78,80,82] },
  ],
  2: [ // Physics I
    { id:7,  student_name:'Grace Ong',    avg:91.6, count:5, scores:[88,90,92,94,94] },
    { id:8,  student_name:'Henry Yu',     avg:78.2, count:5, scores:[74,76,78,80,83] },
    { id:9,  student_name:'Iris Cheng',   avg:85.4, count:5, scores:[82,84,86,87,88] },
    { id:10, student_name:'Jake Morales', avg:66.8, count:5, scores:[62,64,68,70,70] },
    { id:11, student_name:'Kim Batista',  avg:88.0, count:5, scores:[84,86,88,90,92] },
  ],
  3: [ // English 101
    { id:12, student_name:'Leo Garcia',   avg:83.6, count:5, scores:[78,82,84,87,87] },
    { id:13, student_name:'Mia Torres',   avg:92.4, count:5, scores:[90,91,93,94,94] },
    { id:14, student_name:'Noel Ramos',   avg:71.2, count:5, scores:[68,70,72,73,73] },
    { id:15, student_name:'Olivia Chan',  avg:88.8, count:5, scores:[85,87,89,91,92] },
  ],
};

const MOCK_ANALYTICS = {
  1: { stats:{ avg:79.7, highest:99, lowest:58, student_count:6, grade_a:1, grade_b:3, grade_c:1, grade_f:1 }, students: MOCK_STUDENTS[1] },
  2: { stats:{ avg:82.0, highest:94, lowest:62, student_count:5, grade_a:2, grade_b:2, grade_c:1, grade_f:0 }, students: MOCK_STUDENTS[2] },
  3: { stats:{ avg:84.0, highest:94, lowest:68, student_count:4, grade_a:2, grade_b:2, grade_c:0, grade_f:0 }, students: MOCK_STUDENTS[3] },
};

// ── In-memory stores for demo adds ───────────────────────────
let _grades  = [...MOCK_GRADES];
let _habits  = [...MOCK_HABITS];
let _classes = [...MOCK_CLASSES];
let _nextId  = 100;

// ── Auth ─────────────────────────────────────────────────────
function getUser() {
  if (DEMO_MODE) {
    const raw = localStorage.getItem('ta_user');
    if (!raw) return null;
    try { return JSON.parse(raw); } catch { return null; }
  }
  try {
    const raw = localStorage.getItem('ta_user');
    if (!raw) return null;
    const u = JSON.parse(raw);
    if (!u || !u.id || !u.name || !u.role) { localStorage.removeItem('ta_user'); return null; }
    return u;
  } catch { localStorage.removeItem('ta_user'); return null; }
}

function logout() {
  localStorage.removeItem('ta_user');
  window.location.href = './login.html';
}

function requireAuth(role) {
  const u = getUser();
  if (!u) {
    if (!window.location.pathname.includes('login.html')) {
      window.location.href = './login.html';
    }
    return null;
  }
  if (role && u.role !== role) {
    const target = u.role === 'professor' ? './prof-dashboard.html' : './stu-dashboard.html';
    if (!window.location.pathname.includes(target.replace('./', ''))) {
      window.location.href = target;
    }
    return null;
  }
  return u;
}

// ── Demo API ─────────────────────────────────────────────────

const demoAPI = {

  // Student grades
  getGrades(userId) {
    return [..._grades];
  },

  addGrade(data) {
    const pct = +((data.score / data.max_score) * 100).toFixed(1);
    const g = { id: _nextId++, pct, created_at: new Date().toISOString(), ...data };
    _grades.push(g);
    return { success: true, id: g.id };
  },

  deleteGrade(id) {
    _grades = _grades.filter(g => g.id !== id);
    return { success: true };
  },

  // Habits
  getHabits() {
    return [..._habits];
  },

  getTodayHabits() {
    return [..._habits];
  },

  createHabit(data) {
    const h = {
      id: _nextId++, done_today: false, streak: 0,
      log_count: 0, last_7: [0,0,0,0,0,0,0], effectiveness: 0,
      ...data
    };
    _habits.push(h);
    return { success: true, id: h.id };
  },

  toggleHabit(habitId, done) {
    const h = _habits.find(h => h.id === habitId);
    if (h) {
      h.done_today = done;
      if (done) { h.streak++; h.log_count++; h.last_7 = [...h.last_7.slice(1), 1]; }
      else       { h.streak = Math.max(0, h.streak-1); h.last_7 = [...h.last_7.slice(1), 0]; }
    }
    return { success: true };
  },

  // Professor
  getClasses(userId) {
    return [..._classes];
  },

  createClass(data) {
    const c = { id: _nextId++, ...data };
    _classes.push(c);
    MOCK_STUDENTS[c.id] = [];
    MOCK_ANALYTICS[c.id] = { stats:{ avg:0, highest:0, lowest:0, student_count:0, grade_a:0, grade_b:0, grade_c:0, grade_f:0 }, students:[] };
    return { success: true, id: c.id };
  },

  getStudents(classId) {
    return MOCK_STUDENTS[classId] || [];
  },

  addStudent(data) {
    const s = { id: _nextId++, avg: null, count: 0, scores: [], grades: [], student_name: data.student_name };
    if (!MOCK_STUDENTS[data.class_id]) MOCK_STUDENTS[data.class_id] = [];
    MOCK_STUDENTS[data.class_id].push(s);
    return { success: true, id: s.id };
  },

  addProfGrade(data) {
    const pct = +((data.score / data.max_score) * 100).toFixed(1);
    // Find student and update their scores
    for (const classId in MOCK_STUDENTS) {
      const stu = MOCK_STUDENTS[classId].find(s => s.id === data.student_id);
      if (stu) {
        stu.scores.push(pct);
        stu.count++;
        stu.avg = +( stu.scores.reduce((a,b)=>a+b,0) / stu.scores.length ).toFixed(1);
        if (!stu.grades) stu.grades = [];
        stu.grades.push({ assignment_name: data.assignment_name, type: data.type,
          score: data.score, max_score: data.max_score, pct, grade_date: data.grade_date });
        break;
      }
    }
    return { success: true, id: _nextId++ };
  },

  getAnalytics(classId) {
    const data = MOCK_ANALYTICS[classId];
    if (!data) return { stats:{}, students:[] };
    // Recalculate stats from current student data
    const students = MOCK_STUDENTS[classId] || [];
    const allScores = students.flatMap(s => s.scores);
    if (allScores.length) {
      const a = avg(allScores);
      data.stats.avg     = +a.toFixed(1);
      data.stats.highest = Math.max(...allScores);
      data.stats.lowest  = Math.min(...allScores);
      data.stats.student_count = students.length;
      data.stats.grade_a = allScores.filter(s => s >= 90).length;
      data.stats.grade_b = allScores.filter(s => s >= 80 && s < 90).length;
      data.stats.grade_c = allScores.filter(s => s >= 70 && s < 80).length;
      data.stats.grade_f = allScores.filter(s => s < 70).length;
    }
    data.students = students;
    return data;
  },
};

// ── Fetch wrapper — uses demo or real API ─────────────────────
async function apiPost(url, data) {
  if (!DEMO_MODE) {
    try {
      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      });
      return res.json();
    } catch { return { error: 'Network error' }; }
  }
  // Route demo posts
  const action = new URL(url, location.origin).searchParams.get('action') || '';
  if (url.includes('student_grades'))    return demoAPI.addGrade(data);
  if (url.includes('student_habits') && action === 'create') return demoAPI.createHabit(data);
  if (url.includes('student_habits') && action === 'toggle') return demoAPI.toggleHabit(data.habit_id, data.done);
  if (url.includes('professor_grades') && action === 'create_class')  return demoAPI.createClass(data);
  if (url.includes('professor_grades') && action === 'add_student')   return demoAPI.addStudent(data);
  if (url.includes('professor_grades') && action === 'add_grade')     return demoAPI.addProfGrade(data);
  return { success: true };
}

async function apiFetch(url) {
  if (!DEMO_MODE) {
    try { return await (await fetch(url)).json(); } catch { return []; }
  }
  const u      = new URL(url, location.origin);
  const action = u.searchParams.get('action') || '';
  const params = Object.fromEntries(u.searchParams.entries());

  if (url.includes('student_grades'))                          return demoAPI.getGrades(params.user_id);
  if (url.includes('student_habits') && action === 'list')     return demoAPI.getHabits();
  if (url.includes('student_habits') && action === 'today')    return demoAPI.getTodayHabits();
  if (url.includes('professor_grades') && action === 'classes') return demoAPI.getClasses(params.user_id);
  if (url.includes('professor_grades') && action === 'students') return demoAPI.getStudents(+params.class_id);
  if (url.includes('professor_grades') && action === 'analytics') return demoAPI.getAnalytics(+params.class_id);
  return [];
}

async function apiDelete(url) {
  if (!DEMO_MODE) {
    try { return await (await fetch(url, { method:'DELETE' })).json(); } catch { return { error:'Network error' }; }
  }
  const u  = new URL(url, location.origin);
  const id = +u.searchParams.get('id');
  if (url.includes('student_grades')) return demoAPI.deleteGrade(id);
  return { success: true };
}

// ── Toast ────────────────────────────────────────────────────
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

// ── Analytics helpers ────────────────────────────────────────
function getTrend(scores) {
  if (!scores || scores.length < 2) return { label:'Not enough data', cls:'flat', arrow:'→' };
  const n  = scores.length;
  const mx = (n - 1) / 2;
  const my = scores.reduce((a, b) => a + b, 0) / n;
  let num = 0, den = 0;
  scores.forEach((s, i) => { num += (i - mx) * (s - my); den += (i - mx) ** 2; });
  const slope = den ? num / den : 0;
  if (slope > 0.5)  return { label:'Improving', cls:'up',   arrow:'↑' };
  if (slope < -0.5) return { label:'Declining', cls:'down', arrow:'↓' };
  return               { label:'Stable',     cls:'flat', arrow:'→' };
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

// ── Ring ─────────────────────────────────────────────────────
function buildRing(svgEl, pct, color, trackColor) {
  if (!svgEl) return;
  trackColor = trackColor || 'rgba(255,255,255,0.06)';
  const r = 46, cx = 55, cy = 55;
  const circ = 2 * Math.PI * r;
  const dash  = (Math.min(Math.max(+pct || 0, 0), 100) / 100) * circ;
  svgEl.innerHTML = `
    <circle cx="${cx}" cy="${cy}" r="${r}" fill="none"
      stroke="${trackColor}" stroke-width="9" stroke-linecap="round"/>
    <circle cx="${cx}" cy="${cy}" r="${r}" fill="none"
      stroke="${color}" stroke-width="9"
      stroke-dasharray="${dash.toFixed(2)} ${circ.toFixed(2)}"
      stroke-linecap="round"
      transform="rotate(-90 ${cx} ${cy})"/>`;
}

// ── Date helpers ─────────────────────────────────────────────
function todayISO() { return new Date().toISOString().split('T')[0]; }

function formatDate(iso) {
  if (!iso) return '—';
  try {
    return new Date(iso + 'T00:00:00').toLocaleDateString('en-US',
      { month:'short', day:'numeric', year:'numeric' });
  } catch { return iso; }
}

function initials(name) {
  if (!name) return '?';
  return name.split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
}

// ── Chart defaults ───────────────────────────────────────────
function chartDefaults() {
  if (typeof Chart === 'undefined') return;
  Chart.defaults.color       = '#8A9BBF';
  Chart.defaults.font.family = "'Inter', sans-serif";
  Chart.defaults.font.size   = 11;
}

function lineChartConfig(labels, data, color, label) {
  color = color || '#F5A623';
  label = label || 'Score %';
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
        label, data,
        borderColor: color,
        backgroundColor: bg,
        tension: 0.4, fill: true,
        pointBackgroundColor: (data||[]).map(v =>
          v >= 90 ? '#00C896' : v >= 70 ? color : '#E8453C'),
        pointRadius: 4, pointHoverRadius: 6,
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: { min:0, max:100,
          ticks: { callback: v => v+'%', color:'#556070', font:{size:10} },
          grid:  { color:'rgba(255,255,255,0.04)' }, border:{ display:false } },
        x: { ticks: { color:'#556070', font:{size:10}, maxRotation:0 },
          grid:{ display:false }, border:{ display:false } }
      }
    }
  };
}
