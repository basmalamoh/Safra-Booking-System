<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>سفرة – احجز رحلتك</title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Flatpickr -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">

  <style>

.footer-section {
  background: #083549;
  color: white;
  padding: 60px 0 25px 0;
  border-top-left-radius: 18px;
  border-top-right-radius: 18px;
}

.footer-title {
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 15px;
}

.footer-text {
  color: #ffffff;
  font-size: 14px;
  line-height: 1.8;
}

.footer-list {
  list-style: none;
  padding: 0;
}

.footer-list li {
  margin-bottom: 10px;
}

.footer-list a {
  color: #A1C6D4;
  text-decoration: none;
  transition: 0.2s;
}

.footer-list a:hover {
  color: #ffffff;
}

.social-icons i {
  font-size: 22px;
  margin-left: 15px;
  color: #A1C6D4;
  transition: 0.2s;
  cursor: pointer;
}

.social-icons i:hover {
  color: #ffffff;
}

.footer-bottom {
  margin-top: 40px;
  border-top: 1px solid rgba(255,255,255,0.2);
  padding-top: 15px;
  font-size: 14px;
  color: #A1C6D4;
}


    body {
      background: #F3F8FA;
      font-family: 'Cairo', sans-serif;
    }

 /* NAVBAR STYLE */
.navbar-custom {
  background: #ffffff;
  padding: 12px 50px;
  border-radius: 0 0 22px 22px; /* زوايا ناعمة من الأسفل */
  box-shadow: 0 3px 10px rgba(0,0,0,0.07);
}

.navbar-custom a {
  color: #0A4F67;
  font-weight: 600;
  text-decoration: none; /* شيل الخط من تحت */
  margin-left: 22px;
  transition: 0.25s;
}

/* hover */
.navbar-custom a:hover {
  color: #083549;
  transform: translateY(-2px);
}


    .page-title {
      font-size: 32px;
      font-weight: 700;
      color: #0A4F67;
      margin: 40px 0 25px 0;
    }

    .white-card {
      background: #FFFFFF;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      margin-bottom: 25px;
    }

    .section-title {
      font-size: 18px;
      font-weight: 700;
      color: #0A4F67;
      margin-bottom: 18px;
    }

    .form-select {
      padding: 12px;
      border-radius: 14px;
    }

    /* TIME BUTTONS */
    .time-btn {
      background: #ffffff;
      border: 1px solid #E2E8F0;
      padding: 14px 26px;
      border-radius: 14px;
      font-weight: 600;
      margin-bottom: 10px;
      transition: 0.2s;
      width: 100%;
    }

    .time-btn:hover {
      background: #0A4F67;
      color: #fff;
      border-color: #0A4F67;
    }

    .time-btn.active {
      background: #0A4F67 !important;
      color: #fff !important;
    }

    /* Summary */
    .summary-card {
      background: #083549;
      padding: 28px;
      border-radius: 20px;
      color: #ffffff;
      min-height: 360px;
    }

    .summary-title { font-size: 22px; font-weight: 700; margin-bottom: 20px; }
    .summary-label { color: #A1C6D4; font-size: 15px; }
    .summary-value { font-size: 22px; font-weight: 700; margin-bottom: 20px; }

    .divider {
      border-bottom: 1px solid rgba(255,255,255,0.25);
      margin: 20px 0;
    }

    .continue-btn {
      width: 100%;
      background: #0A4F67;
      color: #fff;
      padding: 12px 0;
      font-size: 17px;
      font-weight: 600;
      border-radius: 12px;
      border: none;
      transition: 0.2s;
    }

    /* Flatpickr styling */
    .flatpickr-calendar {
      border-radius: 14px;
      font-family: "Cairo", sans-serif;
      box-shadow: 0 5px 25px rgba(0,0,0,0.15);
    }
    .flatpickr-day.selected {
      background: #0A4F67 !important;
      border-color: #0A4F67 !important;
      color: white;
    }
    .flatpickr-day:hover {
      background: #1282A5 !important;
      color: white !important;
    }
    /* NEW TIME GRID */
.times-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
  gap: 10px;
}

.time-btn {
  width: 100% !important;
  padding: 10px 0;
  border-radius: 12px;
  font-size: 14px;
}

  </style>
</head>

<body>

<nav class="navbar navbar-custom d-flex justify-content-between align-items-center">

  <!-- Logo -->
  <div>
    <a href="homepage.html">
  <img src="images/bluelogo.png" class="safra-logo"  style="height:100px;">
</a>
  </div>

  <!-- Links -->
  <div class="d-flex align-items-center">
    <a href="homepage.html">الرئيسية</a>
    <a href="booking.html">الرحلات</a>
    <a href="#">المساعدة</a>
    <a href="#">من نحن</a>
  </div>

  <!-- User -->
<div class="d-flex align-items-center">

  <!-- User Name -->
  <span id="userDisplayName" class="fw-semibold text-dark me-2"></span>

 

  <!-- Logout -->
  <a href="form.php" class="text-dark ms-3" style="text-decoration:none;">
    <i class="bi bi-box-arrow-left"></i>
  </a>
</div>
</nav>


<div class="container">

  <h2 class="page-title">احجز رحلتك →</h2>

  <div class="row">

    <!-- LEFT -->
    <div class="col-lg-8">

      <!-- Details -->
      <div class="white-card">
        <div class="section-title"><i class="bi bi-geo-alt"></i> تفاصيل الرحلة</div>

        <div class="row g-3 mt-2">
          <div class="col-md-12">
            <label class="mb-2 fw-semibold">اختر وجهتك</label>
            <select id="route-select" class="form-select"></select>
          </div>
        </div>
      </div>

      <!-- Date + Time -->
      <div class="white-card">
        <div class="section-title"><i class="bi bi-clock"></i> اختر التاريخ والوقت</div>

        <div class="row">

          <!-- Date -->
          <div class="col-md-6 mb-3">
            <label class="fw-semibold mb-2"><i class="bi bi-calendar3"></i> التاريخ</label>

            <input id="booking-date" class="form-control" placeholder="اختر التاريخ"
              style="padding: 14px; border-radius: 14px;">
          </div>

       <!-- Time -->
<div class="col-md-6">
  <label class="fw-semibold mb-2">الأوقات المتاحة</label>

  <div id="times-container" class="times-grid"></div>
</div>


        </div>
      </div>

    </div>

    <!-- Summary -->
    <div class="col-lg-4">
      <div class="summary-card">

  <div class="summary-title">ملخص الرحلة</div>

  <div class="summary-label">تاريخ الرحلة</div>
  <div class="summary-value" id="selected-date">--/--/----</div>

  <div class="summary-label">من</div>
  <div class="summary-value" id="summary-from">---</div>

  <div class="summary-label">إلى</div>
  <div class="summary-value" id="summary-to">---</div>

  <div class="summary-label">الوقت المختار</div>
  <div class="summary-value" id="selected-time">--:--</div>

  <button id="continueSeats" class="continue-btn mt-3">متابعة لاختيار المقاعد</button>

</div>

    </div>

  </div>
</div>

<footer class="footer-section mt-5">
  <div class="container">

    <div class="row">

      <!-- Logo + Description -->
      <div class="col-lg-4 mb-4">
        <div class="d-flex align-items-center mb-3">
          <img src="images/whitelogo.png" class="footer-logo" style="height:100px;">
        </div>
        <p class="footer-text">
          منصتك الأولى لحجز تذاكر السفر البري   
          بأسهل الطرق وأفضل الأسعار في فلسطين.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-4 mb-4">
        <h5 class="footer-title">روابط سريعة</h5>

        <ul class="footer-list">
          <li><a href="homepage.html">عن سفرة</a></li>
          <li><a href="#">الرحلات</a></li>
          <li><a href="#">الأسئلة الشائعة</a></li>
          <li><a href="#">اتصل بنا</a></li>
        </ul>
      </div>

      <!-- Support -->
      <div class="col-lg-4 mb-4">
        <h5 class="footer-title">الدعم</h5>

        <ul class="footer-list">
          <li><a href="#">سياسة الخصوصية</a></li>
          <li><a href="#">شروط الاستخدام</a></li>
          <li><a href="#">الإبلاغ عن مشكلة</a></li>
        </ul>

        <div class="social-icons mt-3">
          <i class="bi bi-twitter"></i>
          <i class="bi bi-instagram"></i>
          <i class="bi bi-facebook"></i>
        </div>

      </div>

    </div>

    <div class="footer-bottom text-center mt-4">
      © 2025 Safra Travel Platform. All rights reserved.
    </div>

  </div>
</footer>


<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ar.js"></script>

<script>

  // Flatpickr
  flatpickr("#booking-date", {
    locale: "ar",
    dateFormat: "Y-m-d",
    minDate: "today",
    disableMobile: "true"
  });

  const routeSelect = document.getElementById('route-select');
  const timesContainer = document.getElementById('times-container');
  const selectedTimeBox = document.getElementById('selected-time');
  const summaryFrom = document.getElementById('summary-from');
  const summaryTo   = document.getElementById('summary-to');

  async function loadRoutes() {
    const res = await fetch('trips.php?mode=routes');
    const data = await res.json();
    const routes = data.routes || [];
    const opts = routes.map(r => `<option value="${r.from}|${r.to}">${r.label}</option>`).join('');
    routeSelect.innerHTML = opts;
    updateSummary();
    loadTimes();
  }

  function formatTime24To12(t) {
    const [h, m] = t.split(':');
    let hour = parseInt(h, 10);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    hour = hour % 12 || 12;
    return `${ampm} ${String(hour).padStart(2,'0')}:${m}`;
  }

  function currentFrom() {
    const v = routeSelect.value || '';
    return v.split('|')[0] || '';
  }
  function currentTo() {
    const v = routeSelect.value || '';
    return v.split('|')[1] || '';
  }

  async function loadTimes() {
    const from = currentFrom();
    const to   = currentTo();
    if (!from || !to) return;
    const dateVal = document.getElementById('booking-date').value || '';
    if (!dateVal) {
      timesContainer.innerHTML = '<div class="text-muted">اختر التاريخ أولاً لعرض الأوقات</div>';
      selectedTimeBox.textContent = '--:--';
      return;
    }
    const res = await fetch(`trips.php?mode=times&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}&date=${encodeURIComponent(dateVal)}`);
    const data = await res.json();
    const times = data.times || [];
    timesContainer.innerHTML = '';
    if (times.length === 0) {
      timesContainer.innerHTML = '<div class="text-muted">لا توجد أوقات متاحة للمسار المحدد</div>';
      selectedTimeBox.textContent = '--:--';
      return;
    }
    times.forEach(item => {
      const btn = document.createElement('button');
      btn.className = 'time-btn';
      const label = formatTime24To12(item.time) + (item.full ? ' (فل)' : '');
      btn.textContent = label;
      if (item.full) btn.dataset.full = 'true';
      btn.dataset.tripId = item.trip_id;
      btn.dataset.time24 = item.time;
      if (item.full) {
        btn.disabled = true;
        btn.style.opacity = '0.6';
        btn.style.cursor = 'not-allowed';
      } else {
        btn.addEventListener('click', () => {
          document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
          selectedTimeBox.textContent = formatTime24To12(item.time);
          window.selectedTripId = btn.dataset.tripId;
          window.selectedTime24 = btn.dataset.time24;
        });
      }
      timesContainer.appendChild(btn);
    });
  }

  // DATE DISPLAY
  const dateInput = document.getElementById('booking-date');
  const selectedDateBox = document.getElementById('selected-date');

  dateInput.addEventListener('change', () => {
    selectedDateBox.textContent = dateInput.value;
  });
  function updateSummary() {
    summaryFrom.textContent = currentFrom() || '---';
    summaryTo.textContent   = currentTo() || '---';
  }

  routeSelect.addEventListener('change', () => { updateSummary(); loadTimes(); });
  document.getElementById('booking-date').addEventListener('change', () => { loadTimes(); });

  loadRoutes();

  fetch('me.php').then(r=>r.json()).then(j=>{
    const el = document.getElementById('userDisplayName');
    if (el) el.textContent = j.display_name || '';
  });

  document.getElementById('continueSeats').addEventListener('click', async () => {
    const from = currentFrom();
    const to   = currentTo();
    const dateVal = document.getElementById('booking-date').value || '';
    if (!from || !to || !dateVal || !window.selectedTripId || !window.selectedTime24) {
      alert('يرجى اختيار الوجهة والتاريخ والوقت أولاً');
      return;
    }

    try {
      const res = await fetch(`trips.php?mode=times&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}&date=${encodeURIComponent(dateVal)}`);
      const data = await res.json();
      const times = data.times || [];
      const sel = times.find(x => String(x.trip_id) === String(window.selectedTripId));
      if (sel && sel.full) { alert('هذا الموعد ملان ولا يمكن حجزه'); return; }
    } catch (e) {}

    try { localStorage.removeItem('editTicketData'); } catch (e) {}
    const tripData = {
      from: summaryFrom.textContent,
      to: summaryTo.textContent,
      date: document.getElementById('booking-date').value,
      time: document.getElementById('selected-time').textContent,
      time24: window.selectedTime24 || '',
      trip_id: parseInt(window.selectedTripId || '0', 10),
      passenger: document.getElementById('userDisplayName').textContent || 'الراكب'
    };
    localStorage.setItem('tripData', JSON.stringify(tripData));
    window.location.href = 'seats.html';
  });

</script>

<script>
fetch('me.php').then(r=>r.json()).then(j=>{const el=document.getElementById('userDisplayName');if(el)el.textContent=j.display_name||'';});
</script>

</body>
</html>
