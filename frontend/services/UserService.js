'use strict';
const UserService = {
  getAll: function (ok, error) { RestClient.get('users', ok, error); },
  getById: function (id, ok, error) { RestClient.get('users/' + id, ok, error); },
  create: function (data, ok, error) { RestClient.post('users', data, ok, error); },
  update: function (id, data, ok, error) { RestClient.patch('users/' + id, data, ok, error); },
  remove: function (id, ok, error) { RestClient.delete('users/' + id, ok, error); }
};
