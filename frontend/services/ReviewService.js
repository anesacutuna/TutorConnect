'use strict';
const ReviewService = {
  getAll: function (ok, error) { RestClient.get('reviews', ok, error); },
  getById: function (id, ok, error) { RestClient.get('reviews/' + id, ok, error); },
  create: function (data, ok, error) { RestClient.post('reviews', data, ok, error); },
  update: function (id, data, ok, error) { RestClient.patch('reviews/' + id, data, ok, error); },
  remove: function (id, ok, error) { RestClient.delete('reviews/' + id, ok, error); }
};
