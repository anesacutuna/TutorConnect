'use strict';
const TutorProfileService = {
  getAll: function (ok, error) { RestClient.get('tutor-profiles', ok, error); },
  getById: function (id, ok, error) { RestClient.get('tutor-profiles/' + id, ok, error); },
  create: function (data, ok, error) { RestClient.post('tutor-profiles', data, ok, error); },
  update: function (id, data, ok, error) { RestClient.patch('tutor-profiles/' + id, data, ok, error); },
  remove: function (id, ok, error) { RestClient.delete('tutor-profiles/' + id, ok, error); }
};
