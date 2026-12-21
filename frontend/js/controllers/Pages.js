'use strict';
const AuthController = {
  init: function () {
    $('#login-form').off('submit').on('submit', function (event) {
      event.preventDefault();
      const data = Object.fromEntries(new FormData(this));
      AuthService.login(data, function (response) {
        Auth.saveToken(response.token);
        window.location.hash = '#home';
        if (window.location.hash === '#home') App.refresh();
      }, function (message) { $('#login-status').text(message); });
    });
    $('#register-form').off('submit').on('submit', function (event) {
      event.preventDefault();
      const data = Object.fromEntries(new FormData(this));
      if (data.password !== $('#register-confirm').val()) {
        $('#register-status').text('Passwords must match.'); return;
      }
      AuthService.register(data, function () {
        $('#register-form')[0].reset();
        RestClient.message('Account created. Please log in.');
        window.location.hash = '#login';
      }, function (message) { $('#register-status').text(message); });
    });
  }
};
const HomeController = {
  init: function () {
    const target = $('#dashboard-data').empty();
    if (!Auth.getUser()) { target.text('Log in to see your dashboard.'); return; }
    AuthService.dashboard(function (data) {
      target.empty().append($('<p>').text('Welcome, ' + Auth.getUser().full_name));
      Object.entries(data).filter(([key]) => key !== 'role').forEach(function ([key, value]) {
        target.append($('<span class="badge text-bg-success me-2">').text(key + ': ' + value));
      });
    });
  }
};
const CatalogController = {
  tutors: [],
  initTutors: function () {
    SubjectService.getAll(function (subjects) {
      const select = $('#subject-filter').empty().append($('<option>').val('').text('All subjects'));
      subjects.forEach(s => select.append($('<option>').val(s.id).text(s.name)));
    });
    const render = function () {
      const query = String($('#tutor-search').val()).toLowerCase();
      const subject = $('#subject-filter').val(), max = Number($('#price-filter').val()) || Infinity;
      const list = $('#tutor-list').empty();
      const rows = CatalogController.tutors.filter(t => (t.full_name + ' ' + t.bio).toLowerCase().includes(query)
        && (!subject || String(t.subject_id) === subject) && Number(t.hourly_rate) <= max);
      rows.forEach(function (t) {
        const card = $('<article class="content-card p-4">');
        card.append($('<h2 class="h5">').text(t.full_name), $('<p>').text(t.bio),
          $('<p class="price">').text(t.hourly_rate + ' KM / hour'),
          $('<a class="btn btn-outline-brand tutor-detail-link" href="#tutor-profile">').attr('data-id', t.id).text('View profile'));
        list.append($('<div class="col-md-6 col-xl-4">').append(card));
      });
      $('#tutor-result-status').text(rows.length + ' tutors found.');
    };
    $('#tutor-filters').off('submit').on('submit', e => e.preventDefault());
    $('#tutor-search, #subject-filter, #price-filter').off('input change').on('input change', render);
    $('#tutor-list').off('click').on('click', '.tutor-detail-link', function () {
      sessionStorage.setItem('tutor_id', $(this).attr('data-id'));
    });
    TutorProfileService.getAll(function (data) { CatalogController.tutors = data; render(); });
  },
  subjects: function () {
    SubjectService.getAll(function (data) {
      const list = $('#subject-list').empty();
      data.forEach(s => list.append($('<div class="col-md-4">').append(
        $('<article class="feature-card">').append($('<h2 class="h4">').text(s.name), $('<p>').text(s.description)))));
    });
  },
  detail: function () {
    const id = sessionStorage.getItem('tutor_id');
    const target = $('#tutor-detail').empty();
    if (!id) { target.text('Choose a tutor from the directory.'); return; }
    TutorProfileService.getById(id, function (t) {
      target.append($('<h2>').text(t.full_name), $('<p>').text(t.bio), $('<p>').text(t.hourly_rate + ' KM / hour'));
      if (Auth.getUser()?.role === 'student') target.append($('<a class="btn btn-brand" href="#booking-form">').text('Request lesson'));
      else target.append($('<a class="btn btn-brand" href="#login">').text('Log in to request a lesson'));
    });
  },
  booking: function () {
    TutorProfileService.getAll(function (data) {
      const select = $('#booking-tutor').empty().append($('<option>').val('').text('Choose tutor'));
      data.forEach(t => select.append($('<option>').val(t.id).text(t.full_name)));
      select.val(sessionStorage.getItem('tutor_id') || '');
    });
    $('#booking-form').off('submit').on('submit', function (event) {
      event.preventDefault();
      const data = { tutor_profile_id: Number($('#booking-tutor').val()), starts_at: $('#booking-start').val(),
        duration_minutes: Number($('#booking-duration').val()), notes: $('#booking-note').val() };
      BookingService.create(data, function () {
        document.getElementById('booking-form').reset(); window.location.hash = '#bookings'; RestClient.message('Lesson requested.');
      });
    });
  }
};
const ProfileController = {
  init: function () {
    AuthService.me(function (user) { $('#profile-name').val(user.full_name); $('#profile-email').val(user.email); });
    $('#profile-form').off('submit').on('submit', function (event) {
      event.preventDefault();
      AuthService.update(Object.fromEntries(new FormData(this)), function () { RestClient.message('Profile updated. Log in again to refresh your session details.'); });
    });
  }
};
const ResourcesController = {
  init: function () {
    $('#resources-form').off('submit').on('submit', function (event) {
      event.preventDefault();
      const query = $('#resource-query').val();
      const status = $('#resource-status').text('Searching…');
      const results = $('#resource-results').empty();
      const button = $(this).find('button').prop('disabled', true);
      BookService.search(query, function (data) {
        button.prop('disabled', false);
        status.text(data.count + ' books found.');
        data.books.forEach(function (book) {
          const card = $('<article class="content-card p-3 mb-3">');
          if (book.cover_url?.startsWith('https://covers.openlibrary.org/')) {
            card.append($('<img class="book-cover me-3" width="72" loading="lazy">').attr({src: book.cover_url, alt: 'Cover of ' + book.title}));
          }
          card.append($('<h2 class="h5">').text(book.title), $('<p>').text(book.authors.join(', ') || 'Author not listed'));
          if (book.first_publish_year) card.append($('<p>').text(book.first_publish_year));
          if (book.open_library_url?.startsWith('https://openlibrary.org/works/')) {
            card.append($('<a target="_blank" rel="noopener noreferrer">').attr('href', book.open_library_url).text('Open Library'));
          }
          results.append(card);
        });
      }, function (message) { button.prop('disabled', false); status.text(message); });
    });
  }
};
const Pages = {
  'admin-users': CrudController.create('admin-users', UserService, [
    {name:'full_name'}, {name:'email'}, {name:'password'}, {name:'role', options:['student','admin']}
  ]),
  'admin-subjects': CrudController.create('admin-subjects', SubjectService, [{name:'name'}, {name:'description'}]),
  'admin-tutors': CrudController.create('admin-tutors', TutorProfileService, [
    {name:'subject_id', source:SubjectService, label:'subject'}, {name:'full_name'}, {name:'bio'}, {name:'hourly_rate'}
  ]),
  'admin-bookings': CrudController.create('admin-bookings', BookingService, [
    {name:'student_id', source:UserService, label:'student', filter:u => u.role === 'student'},
    {name:'tutor_profile_id', source:TutorProfileService, label:'tutor'}, {name:'starts_at'},
    {name:'duration_minutes'}, {name:'status', options:['pending','confirmed','completed','cancelled']}, {name:'notes'}
  ]),
  'admin-reviews': CrudController.create('admin-reviews', ReviewService, [
    {name:'booking_id', source:BookingService, label:'booking', filter:b => b.status === 'completed'}, {name:'rating'}, {name:'comment'}
  ]),
  'bookings': CrudController.create('bookings', BookingService, [
    {name:'starts_at'}, {name:'duration_minutes'}, {name:'status', options:['cancelled']}, {name:'notes'}
  ]),
  'reviews': CrudController.create('reviews', ReviewService, [
    {name:'booking_id', source:BookingService, label:'completed booking', filter:b => b.status === 'completed'},
    {name:'rating'}, {name:'comment'}
  ])
};
