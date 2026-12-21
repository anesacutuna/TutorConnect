'use strict';
const RestClient = {
  request: function (method, url, data, onSuccess, onError) {
    $.ajax({
      url: Constants.API_BASE_URL + url,
      type: method,
      contentType: 'application/json',
      dataType: 'json',
      data: data == null ? undefined : JSON.stringify(data),
      beforeSend: function (xhr) {
        const token = Auth.getToken();
        if (token) xhr.setRequestHeader('Authorization', 'Bearer ' + token);
      },
      success: function (response) { if (onSuccess) onSuccess(response); },
      error: function (xhr) {
        const message = xhr.responseJSON?.error || (xhr.status === 0 ? 'Cannot reach the server.' : 'Unexpected error (' + xhr.status + ').');
        if (xhr.status === 401 && url !== 'auth/login') {
          Auth.clear(); window.location.hash = '#login'; RestClient.message('Your session has expired. Please log in again.'); return;
        }
        if (xhr.status === 403) { RestClient.message('You do not have permission to do this.'); return; }
        if (onError) onError(message, xhr); else RestClient.message(message);
      }
    });
  },
  message: function (message) {
    $('#app-message').text(message).prop('hidden', false);
  },
  get: function (url, success, error) { RestClient.request('GET', url, null, success, error); },
  post: function (url, data, success, error) { RestClient.request('POST', url, data, success, error); },
  put: function (url, data, success, error) { RestClient.request('PUT', url, data, success, error); },
  patch: function (url, data, success, error) { RestClient.request('PATCH', url, data, success, error); },
  delete: function (url, success, error) { RestClient.request('DELETE', url, null, success, error); }
};
