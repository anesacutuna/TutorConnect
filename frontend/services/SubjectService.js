'use strict';
const SubjectService = {
  getAll: function (ok, error) { RestClient.get('subjects', ok, error); },
  getById: function (id, ok, error) { RestClient.get('subjects/' + id, ok, error); },
  create: function (data, ok, error) { RestClient.post('subjects', data, ok, error); },
  update: function (id, data, ok, error) { RestClient.patch('subjects/' + id, data, ok, error); },
  remove: function (id, ok, error) { RestClient.delete('subjects/' + id, ok, error); }
};
