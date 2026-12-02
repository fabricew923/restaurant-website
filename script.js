// Mobile menu
const navToggle = document.getElementById('navToggle');
const navMenu = document.getElementById('navMenu');
if (navToggle) navToggle.addEventListener('click', () => navMenu.classList.toggle('open'));

// Menu search + category filter
const items = document.querySelectorAll('.menu-item');
if (items.length) {
  const searchBox = document.getElementById('searchBox');
  const buttons = document.querySelectorAll('.filter-btn');
  const noResults = document.getElementById('noResults');
  let category = 'all';
  function applyFilter() {
    const q = searchBox.value.trim().toLowerCase();
    let visible = 0;
    items.forEach(it => {
      const show = (category === 'all' || it.dataset.category === category) && it.dataset.name.includes(q);
      it.style.display = show ? '' : 'none';
      if (show) visible++;
    });
    noResults.style.display = visible ? 'none' : 'block';
  }
  buttons.forEach(b => b.addEventListener('click', () => {
    buttons.forEach(x => x.classList.remove('active'));
    b.classList.add('active');
    category = b.dataset.category;
    applyFilter();
  }));
  searchBox.addEventListener('input', applyFilter);
}

// Form validation (PHP validates again on the server)
function validateForm(form, rules) {
  form.addEventListener('submit', e => {
    const errs = [];
    form.querySelectorAll('input,textarea').forEach(f => f.classList.remove('invalid'));
    rules.forEach(r => {
      const f = form.elements[r.field];
      if (!r.test(f.value.trim())) { errs.push(r.msg); f.classList.add('invalid'); }
    });
    const box = document.getElementById('formErrors');
    if (errs.length) {
      e.preventDefault();
      box.innerHTML = '<div class="alert error"><ul>' + errs.map(m => '<li>' + m + '</li>').join('') + '</ul></div>';
    } else {
      box.innerHTML = '';
    }
  });
}
const emailOk = v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);

const resForm = document.getElementById('reservationForm');
if (resForm) validateForm(resForm, [
  {field:'customer_name', test:v => v.length >= 3, msg:'Enter your full name (min 3 characters).'},
  {field:'email', test:emailOk, msg:'Enter a valid email address.'},
  {field:'phone', test:v => /^\+?[0-9 \-]{7,20}$/.test(v), msg:'Enter a valid telephone number.'},
  {field:'reservation_date', test:v => v !== '' && v >= new Date().toISOString().slice(0,10), msg:'Choose today or a future date.'},
  {field:'reservation_time', test:v => v >= '10:00' && v <= '21:30', msg:'Choose a time between 10:00 and 21:30.'},
  {field:'guests', test:v => v >= 1 && v <= 20, msg:'Guests must be between 1 and 20.'}
]);

const conForm = document.getElementById('contactForm');
if (conForm) validateForm(conForm, [
  {field:'customer_name', test:v => v.length >= 3, msg:'Enter your name (min 3 characters).'},
  {field:'email', test:emailOk, msg:'Enter a valid email address.'},
  {field:'subject', test:v => v.length >= 3, msg:'Enter a subject.'},
  {field:'message', test:v => v.length >= 10, msg:'Message must be at least 10 characters.'}
]);