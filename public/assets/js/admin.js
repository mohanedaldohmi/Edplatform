$(function () {
  loadPosts();
  loadStats();

  $('#postForm').on('submit', function (e) {
    e.preventDefault();
    $.post('/Edplatform/api/posts.php', $(this).serialize() + '&action=create', function (res) {
      if (res.success) {
        $('#postForm')[0].reset();
        loadPosts();
        loadStats();
      } else {
        alert(res.message);
      }
    }, 'json');
  });

  $('#postsTable').on('click', '.delete', function () {
    $.post('/Edplatform/api/posts.php', {action: 'delete', id: $(this).data('id'), csrf_token: $('input[name=csrf_token]').val()}, function(res){
      if (res.success) { loadPosts(); loadStats(); }
    }, 'json');
  });

  function loadPosts() {
    $.getJSON('/Edplatform/api/posts.php?action=list', function (res) {
      const rows = res.data.map(p => `<tr><td>${p.id}</td><td>${p.title}</td><td><button class="btn btn-sm btn-danger delete" data-id="${p.id}">Delete</button></td></tr>`);
      $('#postsTable tbody').html(rows.join(''));
    });
  }

  function loadStats() {
    $.getJSON('/Edplatform/api/stats.php', function (res) {
      $('#count-posts').text(res.posts);
      $('#count-pages').text(res.pages);
      $('#count-users').text(res.users);
      $('#count-comments').text(res.comments);
    });
  }
});
