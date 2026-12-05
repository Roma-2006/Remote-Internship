<?php
include __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-5xl mx-auto mt-10 px-4">

    <h1 class="text-2xl font-bold text-blue-600 mb-6">
        Saved Posts
    </h1>

    <?php if (empty($posts)): ?>

        <p class="text-gray-500 text-center py-10">
            You haven't saved any posts yet.
        </p>

    <?php else: ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <?php foreach ($posts as $post): ?>

                <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">

                    <h2 class="text-xl font-bold text-gray-800 mb-2">
                        <?= htmlspecialchars($post['title']) ?>
                    </h2>

                    <p class="text-sm text-gray-500 mb-2">
                        Company: <?= htmlspecialchars($post['company']) ?>
                    </p>

                    <p class="text-sm text-gray-600 mb-2">
                        Type: <?= htmlspecialchars($post['gig_type']) ?>
                    </p>

                    <p class="text-sm text-gray-600 mb-2">
                        Budget: <?= htmlspecialchars($post['budget']) ?>
                    </p>

                    <p class="text-gray-700 mt-3">
                        <?= htmlspecialchars($post['description']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<?php
include __DIR__ . '/../layouts/footer.php';
?>