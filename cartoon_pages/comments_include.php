<?php

function renderComments(mysqli $conn, string $type, int $targetId, string $action = 'post_comment.php'): void {
    $columns = ['cartoon' => 'cartoon_id', 'episode' => 'episode_id', 'article' => 'article_id'];
    $column  = $columns[$type] ?? 'cartoon_id';

    $stmt = $conn->prepare(
        "SELECT c.body, c.created_at, u.username
         FROM Comments c JOIN Users u ON u.user_id = c.user_id
         WHERE c.$column = ?
         ORDER BY c.created_at DESC"
    );
    $stmt->bind_param("i", $targetId);
    $stmt->execute();
    $comments = $stmt->get_result();
    ?>
        <section class="comments">
        <h2 class="comments-title">
            Comments <span class="comments-count"><?= $comments->num_rows ?></span>
        </h2>

        <?php if (!empty($_SESSION['user_id'])): ?>
            <form class="comment-form" action="<?= htmlspecialchars($action) ?>" method="POST">
                <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
                <input type="hidden" name="target_id" value="<?= $targetId ?>">
                <label for="comment-body" class="visually-hidden">Your comment</label>
                <textarea id="comment-body" name="body" rows="3" maxlength="1000" required
                          placeholder="Write a comment..."></textarea>
                <button type="submit" class="comment-post-btn">Post</button>
            </form>
        <?php else: ?>
            <p class="comments-note">Please log in to leave a comment.</p>
        <?php endif; ?>

        <?php if ($comments->num_rows === 0): ?>
            <p class="comments-note">No comments yet. Be the first!</p>
        <?php endif; ?>

        <?php while ($c = $comments->fetch_assoc()): ?>
            <article class="comment">
                <header class="comment-head">
                    <strong class="comment-user"><?= htmlspecialchars($c['username']) ?></strong>
                    <time class="comment-date" datetime="<?= htmlspecialchars($c['created_at']) ?>">
                        <?= date('j M Y, H:i', strtotime($c['created_at'])) ?>
                    </time>
                </header>
                <p class="comment-body"><?= nl2br(htmlspecialchars($c['body'])) ?></p>
            </article>
        <?php endwhile; ?>
    </section>
    <?php
    $stmt->close();
}
