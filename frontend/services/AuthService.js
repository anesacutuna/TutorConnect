'use strict';
const AuthService = {
  login: function (data, ok, error) { RestClient.post('auth/login', data, ok, error); },
  register: function (data, ok, error) { RestClient.post('auth/register', data, ok, error); },
  update: function (data, ok, error) { RestClient.patch('auth/me', data, ok, error); },
  dashboard: function (ok, error) { RestClient.get('dashboard', ok, error); },
  me: function (ok, error) { RestClient.get('auth/me', ok, error); }
};
