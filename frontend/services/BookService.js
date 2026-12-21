'use strict';
const BookService = {
  search: function (query, ok, error) { RestClient.get('books?q=' + encodeURIComponent(query), ok, error); }
};
