<h1>Список статей</h1>
<ol>
    <?php foreach ($posts as $post): ?>
        <li><?= htmlspecialchars($post->title) ?></li>
    <?php endforeach; ?>
</ol>