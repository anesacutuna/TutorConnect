'use strict';
const App = {
  views: ['home','tutors','subjects','tutor-profile','booking-form','bookings','reviews','resources','profile','login','register','admin','admin-users','admin-subjects','admin-tutors','admin-bookings','admin-reviews','about'],
  protectedViews: ['booking-form','bookings','reviews','profile'],
  show: function () {
    let name = location.hash.slice(1) || 'home';
    const user = Auth.getUser();
    if (!App.views.includes(name)) name = 'home';
    if ((App.protectedViews.includes(name) || name.startsWith('admin')) && !user) name = 'login';
    if (name.startsWith('admin') && !Auth.isAdmin()) { name = 'home'; RestClient.message('You do not have permission to do this.'); }
    if (name === 'booking-form' && Auth.isAdmin()) name = 'admin-bookings';
    if (location.hash !== '#' + name) history.replaceState(null, '', '#' + name);
    App.views.forEach(v => { const element = document.getElementById('view-' + v); if (element) element.hidden = v !== name; });
    $('[data-auth="yes"]').prop('hidden', !user);
    $('[data-auth="no"]').prop('hidden', !!user);
    $('[data-auth="admin"]').prop('hidden', !Auth.isAdmin());
    $('.navbar .nav-link').each(function () { $(this).toggleClass('active', $(this).attr('href') === '#' + name); });
    if (name === 'home') HomeController.init();
    else if (name === 'login' || name === 'register') AuthController.init();
    else if (name === 'tutors') CatalogController.initTutors();
    else if (name === 'subjects') CatalogController.subjects();
    else if (name === 'tutor-profile') CatalogController.detail();
    else if (name === 'booking-form') CatalogController.booking();
    else if (name === 'profile') ProfileController.init();
    else if (name === 'resources') ResourcesController.init();
    else if (Pages[name]) Pages[name].init();
    document.querySelector('#view-' + name + ' h1')?.focus({preventScroll:true});
    document.title = name + ' | TutorConnect';
    window.scrollTo(0, 0);
  },
  refresh: function () { App.show(); },
  init: function () {
    Promise.all(App.views.map(name => $.get('views/' + name + '.html'))).then(function (fragments) {
      const main = $('#main-content').empty().attr('aria-busy', 'false');
      App.views.forEach(function (name, index) {
        main.append($('<section class="view">').attr('id', 'view-' + name).prop('hidden', true).html(fragments[index]));
      });
      window.addEventListener('hashchange', App.show);
      $('#logout-button').on('click', function () { Auth.logout(); });
      App.show();
    }).catch(function () { $('#main-content').text('Could not load application views.').attr('aria-busy', 'false'); });
  }
};
$(App.init);
