<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CMS Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/admin.js"></script>
</head>
<body>
<nav class="navbar navbar-dark bg-dark"><div class="container-fluid"><span class="navbar-brand">لوحة تحكم CMS</span><a class="btn btn-outline-light" href="logout.php">Logout</a></div></nav>
<div class="container py-4">
  <div class="row g-3">
    <div class="col-md-3"><div class="card"><div class="card-body">Posts <span id="count-posts">0</span></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body">Pages <span id="count-pages">0</span></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body">Users <span id="count-users">0</span></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body">Comments <span id="count-comments">0</span></div></div></div>
  </div>
  <hr>
  <h5>Posts (Ajax CRUD)</h5>
  <form id="postForm" class="row g-2">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <div class="col-md-4"><input class="form-control" name="title" placeholder="Title"></div>
    <div class="col-md-6"><input class="form-control" name="content" placeholder="Content"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Save</button></div>
  </form>
  <table class="table mt-3" id="postsTable"><thead><tr><th>ID</th><th>Title</th><th>Actions</th></tr></thead><tbody></tbody></table>
</div>
</body>
</html>
