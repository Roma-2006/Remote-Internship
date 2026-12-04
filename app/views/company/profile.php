<?php
include __DIR__ . '/../layouts/header.php';

$fullName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
$email    = $user['email'] ?? '';
$phone    = $user['phone'] ?? 'Not provided';
$role     = ucfirst($user['role'] ?? '');
$initial  = $fullName !== '' ? strtoupper(substr($fullName, 0, 1)) : '?';
?>

<div class="max-w-3xl mx-auto mt-10 mb-10">

    <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-8">

     
 <span class="hidden sm:inline  text-2xl font-bold text-blue-600 ">Hello, <?= htmlspecialchars($fullName) ?></span>
    
     
       <?php
$pic = !empty($user['profile_image']) ? $user['profile_image'] : 'uploads/img/default.png';
?>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-sm text-green-700">
        <?= htmlspecialchars($_SESSION['flash_success']) ?>
    </div>
<?php unset($_SESSION['flash_success']); endif; ?>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
        <?= htmlspecialchars($_SESSION['flash_error']) ?>
    </div>
<?php unset($_SESSION['flash_error']); endif; ?>

<div class="flex items-center gap-5 mb-8 pt-10">
    <img src="<?= rtrim(BASE_URL, '/') . '/' . htmlspecialchars($pic) ?>"
         alt="Profile picture"
         class="w-36 h-36 rounded-full object-cover border border-gray-200">

    <form method="POST"
          action="<?= rtrim(BASE_URL, '/') ?>/company/updatePhoto"
          enctype="multipart/form-data"
          class="flex flex-col gap-2">
        <input type="file" name="profile_pic" accept="image/png,image/jpeg" required
               class="text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border file:border-gray-300 file:bg-white file:text-sm hover:file:bg-gray-100">
        <button type="submit"
                class="self-start py-2 px-3 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
            Change Photo
        </button>
    </form>
</div>

        <div class="space-y-5">

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Full Name
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?= htmlspecialchars($fullName) ?>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Email Address
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?= htmlspecialchars($email) ?>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Phone
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?= htmlspecialchars($phone) ?>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Account Role
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?= htmlspecialchars($role) ?>
                </div>
            </div>

        </div>
             <div class="mt-8 pt-6 border-t border-gray-200">
    <a href="<?= rtrim(BASE_URL, '/') ?>/company/change_password"
       class="inline-block py-2 px-4 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-100">
        Change Password
    </a>
</div>
    </div>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>