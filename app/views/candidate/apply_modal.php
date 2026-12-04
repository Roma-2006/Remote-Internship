<?php
include __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-5">Apply for this Post</h2>

    <form method="POST"
          action="<?= BASE_URL ?>candidate/submitApplication/<?= (int) $postId ?>">

        <input type="hidden" name="post_id" value="<?= (int) $postId ?>">

        <label class="block font-medium mb-2">
            Your Message
        </label>

        <textarea name="message"
                  required
                  rows="5"
                  class="w-full border rounded-lg p-3"
                  placeholder="Write why you are suitable for this opportunity..."></textarea>

        <button type="submit"
                class="mt-4 bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
            Submit Application
        </button>

    </form>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>