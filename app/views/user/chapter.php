<div class="container-fluid py-3">

    <!-- Group Header / Wallpaper -->
    <div class="group-header position-relative mb-4">
        <img src="<?php echo BASE_URL; ?>/public/images/b&wucc.jpg" 
             class="w-100 rounded" 
             style="height: 300px; object-fit: cover;" 
             alt="Group Banner">
        
        <!-- Group Info Overlay -->
        <div class="group-info position-absolute bottom-0 start-0 p-3 text-white" 
             style="background: rgba(0,0,0,0.5); width: 100%;">
            <h2 class="mb-1">
                <?php echo htmlspecialchars($chapter['chapter_name'] ?? 'Unknown Chapter'); ?>
            </h2>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span><?php echo count($chapter['members'] ?? []); ?> Members</span>
                </div>
                <div>
                    <button class="btn btn-primary btn-sm me-1">
                        <i class="bi bi-person-plus"></i> Invite
                    </button>
                    <button class="btn btn-outline-light btn-sm me-1">
                        <i class="bi bi-share"></i> Share
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        <!-- Burger Button for Left Sidebar (mobile only) -->
        <button class="btn btn-outline-secondary d-md-none mb-3" id="leftSidebarToggle">
            <i class="bi bi-list"></i> Members
        </button>

        <!-- Left Sidebar: Group Members -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm" id="left-sidebar">
                <div class="card-header fw-bold" style="background-color: #FF7F00; color: #fff;">
                    Members
                </div>
                <div class="card-body p-2">
                    <ul class="list-group list-group-flush">
                        <?php if (!empty($chapter['members'])): ?>
                            <?php foreach ($chapter['members'] as $member): ?>
                                <li class="list-group-item">
                                    <?php echo htmlspecialchars($member['fullname']); ?>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item text-muted">No members yet.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Overlay for Left Sidebar -->
        <div id="left-sidebar-overlay" class="overlay"></div>

        <!-- Main Content: Posts -->
        <div class="col-md-6 mb-4">
            <?php if (!empty($chapterPosts)): ?>
                <?php foreach ($chapterPosts as $post): ?>
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <img src="<?php echo BASE_URL; ?>/public/images/default-avatar.jpg" 
                                     class="rounded-circle me-2" width="40" height="40" alt="User Avatar">
                                <div>
                                    <h6 class="mb-0"><?php echo htmlspecialchars($post['author_name']); ?></h6>
                                    <small class="text-muted">
                                        Posted in <?php echo htmlspecialchars($chapter['chapter_name']); ?> • 
                                        <?php echo htmlspecialchars($post['created_at']); ?>
                                    </small>
                                </div>
                            </div>
                            <p class="card-text"><?php echo htmlspecialchars($post['content']); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <button class="btn btn-sm btn-outline-primary me-1 btn-like" 
                                            data-post-id="<?php echo $post['id']; ?>">
                                        <i class="bi bi-hand-thumbs-up"></i> 
                                        Like (<span class="like-count"><?php echo $post['like_count']; ?></span>)
                                    </button>

                                    <button class="btn btn-sm btn-outline-secondary me-1 btn-comment" 
                                            data-post-id="<?php echo $post['id']; ?>">
                                        <i class="bi bi-chat-dots"></i> 
                                        Comment (<span class="comment-count"><?php echo $post['comment_count']; ?></span>)
                                    </button>

                                    <button class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-share"></i> Share
                                    </button>
                                </div>
                            </div>

                            <!-- Comment Section (AJAX loaded) -->
                            <div class="comments-container mt-3" id="comments-<?php echo $post['id']; ?>" style="display: none;">
                                <div class="comment-list"></div>
                                <div class="input-group mt-2">
                                    <input type="text" class="form-control comment-input" placeholder="Write a comment...">
                                    <button class="btn btn-primary btn-send-comment" data-post-id="<?php echo $post['id']; ?>">
                                        Post
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No posts yet in this chapter.</p>
            <?php endif; ?>
        </div>

        <!-- Right Sidebar: Group Chat Channels -->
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

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Sidebar Toggle JS + Comment AJAX -->
<script>
document.querySelectorAll('.btn-comment').forEach(button => {
    button.addEventListener('click', function() {
        const postId = this.dataset.postId;
        const container = document.getElementById('comments-' + postId);
        container.style.display = container.style.display === 'none' ? 'block' : 'none';
        
        // Load comments if first open
        if (container.querySelector('.comment-list').childElementCount === 0) {
            fetch(`?url=user/getComments&post_id=${postId}`)
                .then(res => res.json())
                .then(comments => {
                    const list = container.querySelector('.comment-list');
                    list.innerHTML = comments.map(c => 
                        `<div class="border p-2 mb-1 rounded"><strong>${c.author_name}:</strong> ${c.content}</div>`
                    ).join('');
                });
        }
    });
});

// Send new comment
document.querySelectorAll('.btn-send-comment').forEach(button => {
    button.addEventListener('click', function() {
        const postId = this.dataset.postId;
        const input = this.closest('.input-group').querySelector('.comment-input');
        const content = input.value.trim();
        if (!content) return;

        fetch('?url=user/addComment', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({post_id: postId, content})
        })
        .then(res => res.json())
        .then(comment => {
            const list = document.querySelector(`#comments-${postId} .comment-list`);
            list.insertAdjacentHTML('beforeend', 
                `<div class="border p-2 mb-1 rounded"><strong>${comment.author_name}:</strong> ${comment.content}</div>`
            );
            input.value = '';
        });
    });
});

// Sidebar toggle (mobile)
const leftSidebar = document.getElementById('left-sidebar');
const leftOverlay = document.getElementById('left-sidebar-overlay');
const leftToggleBtn = document.getElementById('leftSidebarToggle');

leftToggleBtn.addEventListener('click', () => {
    leftSidebar.classList.toggle('open');
    leftOverlay.classList.toggle('show');
});

leftOverlay.addEventListener('click', () => {
    leftSidebar.classList.remove('open');
    leftOverlay.classList.remove('show');
});
</script>
