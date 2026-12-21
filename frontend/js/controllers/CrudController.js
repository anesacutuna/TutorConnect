'use strict';
// Shared UI behaviour for the management views. Services own the URLs.
const CrudController = {
  create: function (view, service, fields) {
    let rows = [], editing = null;
    const root = '#view-' + view;
    function reset() {
      editing = null;
      if (view === 'bookings') $(root + ' form').prop('hidden', true);
      const form = $(root + ' form')[0];
      form.reset();
      $(root + ' .form-heading').text('Create record');
      $(root + ' [name="password"]').prop('required', true);
    }
    function render(data) {
      rows = data;
      const body = $(root + ' tbody').empty();
      data.forEach(function (row) {
        const tr = $('<tr>');
        $('<td>').text(row.id).appendTo(tr);
        $('<td>').text(fields.filter(f => f.name !== 'password').map(f => row[f.name] ?? '').join(' · ')).appendTo(tr);
        const actions = $('<td>').appendTo(tr);
        $('<button type="button" class="btn btn-sm btn-outline-brand me-2 btn-edit">Edit</button>').attr('data-id', row.id).appendTo(actions);
        $('<button type="button" class="btn btn-sm btn-outline-danger btn-delete">Delete</button>').attr('data-id', row.id).appendTo(actions);
        body.append(tr);
      });
      if (!data.length) $('<tr><td colspan="3">No records found.</td></tr>').appendTo(body);
    }
    function load() { service.getAll(render); }
    function init() {
      reset();
      fields.filter(f => f.options).forEach(function (f) {
        const select = $(root + ' [name="' + f.name + '"]').empty().append($('<option>').val('').text('Choose ' + f.name));
        f.options.forEach(value => select.append($('<option>').val(value).text(value)));
      });
      fields.filter(f => f.source).forEach(function (f) {
        f.source.getAll(function (data) {
          const select = $(root + ' [name="' + f.name + '"]').empty().append($('<option>').val('').text('Choose ' + f.label));
          data.filter(f.filter || (() => true)).forEach(row => select.append($('<option>').val(row.id).text(row.full_name || row.name || ('#' + row.id + (row.status ? ' · ' + row.status : '')))));
        });
      });
      $(root + ' tbody').off('click')
        .on('click', '.btn-edit', function () {
          const row = rows.find(r => Number(r.id) === Number($(this).data('id')));
          if (!row) return;
          editing = row.id;
          $(root + ' form').prop('hidden', false);
          fields.forEach(function (f) {
            let value = f.name === 'password' ? '' : row[f.name];
            if (f.name === 'starts_at' && value) {
              const date = new Date(String(value).replace(' ', 'T') + 'Z');
              value = new Intl.DateTimeFormat('sv-SE', {timeZone:'Europe/Sarajevo', year:'numeric', month:'2-digit', day:'2-digit', hour:'2-digit', minute:'2-digit', hourCycle:'h23'}).format(date).replace(' ', 'T');
            }
            $(root + ' [name="' + f.name + '"]').val(value);
          });
          $(root + ' [name="password"]').prop('required', false);
          $(root + ' .form-heading').text('Edit record #' + row.id);
        })
        .on('click', '.btn-delete', function () {
          const id = $(this).data('id');
          if (window.confirm('Delete this record?')) service.remove(id, function () { RestClient.message('Record deleted.'); reset(); load(); });
        });
      $(root + ' form').off('submit').on('submit', function (event) {
        event.preventDefault();
        const data = {};
        $(this).serializeArray().forEach(item => { if (item.value !== '' || item.name === 'notes') data[item.name] = item.value; });
        const done = function () { RestClient.message('Record saved.'); reset(); load(); };
        if (view === 'bookings' && editing === null) return;
        if (editing === null) service.create(data, done); else service.update(editing, data, done);
      });
      $(root + ' .btn-reset').off('click').on('click', reset);
      load();
    }
    return { init: init };
  }
};
