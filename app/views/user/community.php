<div class="container-fluid py-3">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm" id="community-sidebar">
        <div class="card-header fw-bold" style="background-color: #FF7F00; color: #fff;">
          Community
        </div>
        <div class="card-body p-3">

          <!-- ✅ Create Post -->
          <button 
            class="btn btn-success w-100 mb-2"
            type="button"
            data-bs-toggle="modal"
            data-bs-target="#createPostModal">
            <i class="bi bi-plus-circle"></i> Create Post
          </button>

          <!-- 📦 Archived -->
          <button 
            id="btnArchived"
            class="btn btn-outline-secondary w-100 mb-4"
            type="button">
            <i class="bi bi-archive-fill"></i> Archived
          </button>

          <!-- 📋 Filters / Navigation -->
          <div class="list-group mb-3">
            <a href="#" class="list-group-item list-group-item-action active" data-filter="all">All Posts</a>
            <a href="#" class="list-group-item list-group-item-action" data-filter="public">Public</a>
            <a href="#" class="list-group-item list-group-item-action" data-filter="my-chapters">My Chapters</a>
          </div>

          <!-- 🧩 Chapters -->
          <h6 class="fw-bold">Chapters</h6>
          <div class="list-group" id="chaptersList">
            <?php if (!empty($chapters)): ?>
              <?php foreach ($chapters as $chapter): ?>
                <a href="?url=user/chapter&id=<?= htmlspecialchars($chapter['id']) ?>" 
                  class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                  <div>
                    <strong><?= htmlspecialchars($chapter['chapter_name']) ?></strong><br>
                    <small class="text-muted"><?= htmlspecialchars($chapter['school_year']) ?></small>
                  </div>
                  <span class="badge bg-success">View</span>
                </a>
              <?php endforeach; ?>
            <?php else: ?>
              <p class="text-muted small px-2">No chapters found.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-6 mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <button class="btn btn-outline-secondary d-md-none" id="communitySidebarToggle">
          <i class="bi bi-list"></i>
        </button>
        <h3 class="fw-bold text-center flex-grow-1 m-0">Forums / Chapters</h3>
        <div style="width:40px;"></div>
      </div>

      <!-- POSTS -->
      <div id="postsContainer">
        <?php if (!empty($posts)): ?>
          <?php foreach ($posts as $post): ?>
            <?php
              $likeCount = $post['like_count'] ?? 0;
              $commCount = $post['comment_count'] ?? 0;
              $userLiked = $post['user_liked'] ?? false;
            ?>
            <div class="card mb-3 shadow-sm" data-post-id="<?= $post['id'] ?>">
              <div class="card-body">
                <!-- Header -->
                <div class="d-flex justify-content-between">
                  <div>
                    <strong><?= htmlspecialchars($post['first_name'] . ' ' . ($post['last_name'] ?? '')) ?></strong><br>
                    <small class="text-muted">
                      <?= htmlspecialchars($post['chapter_name'] ?? 'General') ?> • 
                      <?= date('M j, Y h:i A', strtotime($post['created_at'])) ?>
                    </small>
                  </div>
                  <div class="text-end">
                    <small class="text-muted"><?= htmlspecialchars(ucfirst($post['visibility'])) ?></small>
                  </div>
                </div>

                <!-- Image -->
                <?php if (!empty($post['image'])): ?>
                  <div class="mt-2">
                    <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($post['image']) ?>" 
                      alt="Post Image" class="img-fluid rounded">
                  </div>
                <?php endif; ?>

                <!-- Body -->
                <h5 class="card-title mt-2"><?= htmlspecialchars($post['title']) ?></h5>
                <p class="card-text"><?= nl2br(htmlspecialchars($post['content'])) ?></p>

                <!-- Like / Comment / Share -->
                <div class="d-flex justify-content-between align-items-center">
                  <div class="d-flex flex-wrap gap-1">
                    <button class="btn btn-sm btn-outline-primary btn-like <?= $userLiked ? 'liked' : '' ?>" data-post-id="<?= $post['id'] ?>">
                      <i class="bi bi-hand-thumbs-up"></i> <span class="likes-count"><?= $likeCount ?></span>
                    </button>
                    <button class="btn btn-sm btn-outline-secondary btn-comments" data-post-id="<?= $post['id'] ?>">
                      <i class="bi bi-chat-dots"></i> <span class="comments-count"><?= $commCount ?></span>
                    </button>
                    <button class="btn btn-sm btn-outline-secondary btn-share" data-post-id="<?= $post['id'] ?>">
                      <i class="bi bi-share"></i> Share
                    </button>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted text-center mt-4">No posts yet. Be the first to post!</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Right Sidebar -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm">
        <div class="card-header fw-bold" style="background-color: #FF7F00; color: #fff;">
          Group Chats
        </div>
        <div class="card-body p-2">
          <ul class="list-group">
            <li class="list-group-item"><a href="?url=user/messaging&channel=general"># General</a></li>
            <li class="list-group-item"><a href="?url=user/messaging&channel=work"># Work</a></li>
            <li class="list-group-item"><a href="?url=user/messaging&channel=discussion"># Discussion</a></li>
            <li class="list-group-item"><a href="?url=user/messaging&channel=random"># Random</a></li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- ================= CREATE POST MODAL ================= -->
<div class="modal fade" id="createPostModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false">
  <div class="modal-dialog modal-dialog-centered">
    <form id="createPostForm" class="modal-content" enctype="multipart/form-data">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Create a Post</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <input type="text" id="postTitle" name="title" class="form-control" placeholder="Post Title" required>
        </div>
        <div class="mb-3">
          <textarea id="postContent" name="content" class="form-control" rows="4" placeholder="Write something..." required></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Visibility</label>
          <select id="postVisibility" name="visibility" class="form-select">
            <option value="public">Public</option>
            <option value="private">Private (Chapters only)</option>
          </select>
        </div>
        <div class="mb-3" id="postChaptersWrapper" style="display:none;">
          <label class="form-label">Attach to Chapter(s)</label>
          <select id="postChapters" name="chapters[]" class="form-select" multiple>
            <?php if (!empty($chapters)): ?>
              <?php foreach($chapters as $ch): ?>
                <option value="<?= $ch['id'] ?>"><?= htmlspecialchars($ch['chapter_name']) ?> (<?= htmlspecialchars($ch['school_year']) ?>)</option>
              <?php endforeach; ?>
            <?php endif; ?>
          </select>
          <small class="text-muted">Select one or more chapters for private posts.</small>
        </div>
        <div class="mb-3">
          <label class="form-label">Upload Image (optional)</label>
          <input type="file" name="image" class="form-control" accept="image/*">
        </div>
      </div>
      <div class="modal-footer border-top">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Post</button>
      </div>
    </form>
  </div>
</div>

<!-- ================= COMMENTS MODAL ================= -->
<div class="modal fade" id="commentsModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Post & Comments</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="postDetails" class="mb-3"></div>
        <hr>
        <div id="commentsList"></div>
        <hr>
        <form id="addCommentForm">
          <input type="hidden" id="commentPostId" name="post_id">
          <div class="mb-2">
            <textarea id="commentText" name="content" class="form-control" rows="3" placeholder="Write a comment..." required></textarea>
          </div>
          <div class="text-end">
            <button type="submit" class="btn btn-success">Comment</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Icons + JS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('community-sidebar');
  const toggleBtn = document.getElementById('communitySidebarToggle');

  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
  }

  // ✅ Create Post
  const createForm = document.getElementById('createPostForm');
  if (createForm) {
    createForm.addEventListener('submit', e => {
      e.preventDefault();
      const formData = new FormData(createForm);
      fetch('?url=user/createPostAjax', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(json => {
          if (json.success) {
            bootstrap.Modal.getInstance(document.getElementById('createPostModal')).hide();
            location.reload();
          } else alert('Failed to create post.');
        });
    });
  }

  // ✅ Like / Unlike
  document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-like')) {
      const btn = e.target.closest('.btn-like');
      const postId = btn.dataset.postId;
      fetch('?url=user/ajaxToggleLike', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `post_id=${encodeURIComponent(postId)}`
      }).then(r => r.json()).then(json => {
        if (json.likes !== undefined) {
          btn.querySelector('.likes-count').textContent = json.likes;
          btn.classList.toggle('liked', json.result.action === 'liked');
        } else if (json.error) alert('Please login to like.');
      });
    }
  });

  // ✅ Comments Modal
  document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-comments')) {
      const btn = e.target.closest('.btn-comments');
      const postId = btn.dataset.postId;
      const modalEl = document.getElementById('commentsModal');
      const modal = new bootstrap.Modal(modalEl);
      document.getElementById('commentPostId').value = postId;

      fetch(`?url=user/ajaxGetComments&post_id=${encodeURIComponent(postId)}`)
        .then(r => r.json())
        .then(json => {
          const list = document.getElementById('commentsList');
          list.innerHTML = '';
          if (json.comments?.length) {
            json.comments.forEach(c => {
              const el = document.createElement('div');
              el.className = 'mb-2';
              el.innerHTML = `<strong>${c.first_name || 'User'}</strong> 
                              <small class="text-muted">${new Date(c.created_at).toLocaleString()}</small>
                              <div>${c.content}</div>`;
              list.appendChild(el);
            });
          } else list.innerHTML = '<p class="text-muted">No comments yet.</p>';
          modal.show();
        });
    }
  });

  // ✅ Add Comment
  const addCommentForm = document.getElementById('addCommentForm');
  if (addCommentForm) {
    addCommentForm.addEventListener('submit', e => {
      e.preventDefault();
      const fd = new FormData(addCommentForm);
      fetch('?url=user/ajaxAddComment', {
        method: 'POST',
        body: fd
      }).then(r => r.json()).then(json => {
        if (json.success) location.reload();
        else alert('Failed to add comment.');
      });
    });
  }
});
</script>
