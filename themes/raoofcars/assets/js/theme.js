// Lightweight enhancements for the static HTML site
// 1. Highlight active nav link based on the current page
// 2. Add .scrolled class to navbar after scroll past hero
// 3. Prevent booking form from submitting + show "تم استلام طلبكم"
// 4. Init Lucide icons after DOM ready

document.addEventListener('DOMContentLoaded', function () {
  // Active link
  var path = (location.pathname.split('/').pop() || 'index.html').toLowerCase();
  document.querySelectorAll('.nav-links a').forEach(function (a) {
    var href = (a.getAttribute('href') || '').toLowerCase();
    if (href === path || (path === '' && href === 'index.html')) a.classList.add('active');
  });

  // Scrolled navbar
  var nav = document.querySelector('.nav');
  if (nav) {
    var onScroll = function () {
      if (window.scrollY > 80) nav.classList.add('scrolled');
      else nav.classList.remove('scrolled');
    };
    window.addEventListener('scroll', onScroll);
    onScroll();
  }

  // Booking form submit
  var form = document.querySelector('.book-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = form.querySelector('button[type=submit] .btn-label');
      var original = btn ? btn.textContent : null;
      if (btn) btn.textContent = 'تم استلام طلبكم';
      setTimeout(function () { if (btn && original) btn.textContent = original; }, 3500);
    });
  }

  // Lucide
  if (window.lucide) window.lucide.createIcons({ attrs: { 'stroke-width': 1.75 } });
});
