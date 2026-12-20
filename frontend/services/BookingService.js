'use strict';
const BookingService = {
  getAll: function (ok, error) { RestClient.get('bookings', ok, error); },
  getById: function (id, ok, error) { RestClient.get('bookings/' + id, ok, error); },
  create: function (data, ok, error) { RestClient.post('bookings', data, ok, error); },
  update: function (id, data, ok, error) { RestClient.patch('bookings/' + id, data, ok, error); },
  remove: function (id, ok, error) { RestClient.delete('bookings/' + id, ok, error); }
};
