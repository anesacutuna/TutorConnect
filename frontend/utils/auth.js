'use strict';
const Auth = {
  saveToken: function (token) { localStorage.setItem(Constants.TOKEN_KEY, token); },
  getToken: function () { return localStorage.getItem(Constants.TOKEN_KEY); },
  clear: function () { localStorage.removeItem(Constants.TOKEN_KEY); },
  getUser: function () {
    try {
      const token = Auth.getToken();
      if (!token) return null;
      const part = token.split('.')[1].replace(/-/g, '+').replace(/_/g, '/');
      const payload = JSON.parse(new TextDecoder().decode(Uint8Array.from(atob(part), c => c.charCodeAt(0))));
      if (!payload.exp || payload.exp * 1000 <= Date.now()) { Auth.clear(); return null; }
      return payload.user;
    } catch { Auth.clear(); return null; }
  },
  isAdmin: function () { return Auth.getUser()?.role === 'admin'; },
  logout: function () { Auth.clear(); window.location.hash = '#login'; }
};
