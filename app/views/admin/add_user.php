<?php

include __DIR__ . '/../layouts/header.php';
$baseUrl = rtrim(BASE_URL, '/');
$errors  = $errors ?? [];
$old     = $old ?? [];
$e       = fn($k) => htmlspecialchars($old[$k] ?? '', ENT_QUOTES);
?>


<div class="max-w-md mx-auto mt-10">
    <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6">

        <h1 class="text-2xl font-bold text-center text-blue-600">
            Add User
        </h1>

        <form method="POST"
            enctype="multipart/form-data"
            action="<?= $baseUrl ?>/admin/add_user"
            class="mt-5 space-y-4">

            <div>
                <label for="name" class="block text-sm font-medium mb-1">
                    Name
                </label>

                <input
                    id="fname"
                    name="fname"
                    type="text"
                    value="<?= $e('fname') ?>"
                    placeholder="First Name"
                    required
                    autofocus
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <input
                    id="lname"
                    name="lname"
                    type="text"
                    value="<?= $e('lname') ?>"
                    placeholder="Last Name"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium mb-1">
                    Phone Number
                </label>

                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    value="<?= $e('phone') ?>"
                    placeholder="Phone Number"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
<!--      PROFILE_IMAGE -->
            <div>
                <label for="profile_pic" class="form-label">Profile Image</label>
                <input type="file" id="profile_pic" name="profile_pic" accept="image/png,image/jpeg"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <div class="text-red-600 text-sm">
                    <?= htmlspecialchars($errors['profile_pic'] ?? '') ?>
                </div>

            </div>
 <!-- Date of Birth -->
<div>
    <label class="block text-sm font-medium mb-1">Date of Birth</label>

    <div class="grid grid-cols-3 gap-3">
        <?php
        $selectClass = "w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500";
        $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        ?>

        <select name="birth_day" required class="<?= $selectClass ?>">
            <option value="" disabled hidden <?= empty($old['birth_day']) ? 'selected' : '' ?>>Day</option>
            <?php for ($d = 1; $d <= 31; $d++): ?>
                <option value="<?= $d ?>" <?= (int)($old['birth_day'] ?? 0) === $d ? 'selected' : '' ?>><?= $d ?></option>
            <?php endfor; ?>
        </select>

        <select name="birth_month" required class="<?= $selectClass ?>">
            <option value="" disabled hidden <?= empty($old['birth_month']) ? 'selected' : '' ?>>Month</option>
            <?php foreach ($months as $i => $month): ?>
                <option value="<?= $i + 1 ?>" <?= (int)($old['birth_month'] ?? 0) === $i + 1 ? 'selected' : '' ?>><?= $month ?></option>
            <?php endforeach; ?>
        </select>

        <select name="birth_year" required class="<?= $selectClass ?>">
            <option value="" disabled hidden <?= empty($old['birth_year']) ? 'selected' : '' ?>>Year</option>
            <?php for ($y = (int) date('Y'); $y >= (int) date('Y') - 100; $y--): ?>
                <option value="<?= $y ?>" <?= (int)($old['birth_year'] ?? 0) === $y ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
    </div>
</div>
<!--     Gender -->
            <div>
                <label for="gender" class="block text-sm font-medium mb-1">
                    Gender
                </label>

               <select id="gender" name="gender" required class="<?= $selectClass ?>">
    <option value="" disabled hidden <?= empty($old['gender']) ? 'selected' : '' ?>>-</option>
    <option value="Female" <?= ($old['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
    <option value="Male"   <?= ($old['gender'] ?? '') === 'Male'   ? 'selected' : '' ?>>Male</option>
</select>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>

                <input type="email" id="email" required placeholder="Enter your email" name="email" value="<?= $e('email') ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <?php if (!empty($errors['email'])): ?>
                    <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="role" class="block text-sm font-medium mb-1">
                    User Role
                </label>

                <select id="role" name="role" required class="<?= $selectClass ?>">
    <option value="" disabled hidden <?= empty($old['role']) ? 'selected' : '' ?>>-</option>
    <?php foreach (['admin' => 'Admin', 'company' => 'Company', 'candidate' => 'Candidate'] as $v => $label): ?>
        <option value="<?= $v ?>" <?= ($old['role'] ?? '') === $v ? 'selected' : '' ?>><?= $label ?></option>
    <?php endforeach; ?>
</select>
            </div>

            <div>
                <label for="username" class="block text-sm font-medium mb-1">
                    Username
                </label>

                <input
                    id="username"
                    name="username"
                    type="text"
                    value="<?= $e('username') ?>"
                    placeholder="Username"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <?php if (!empty($errors['username'])): ?>
                    <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['username']) ?></p>
                <?php endif; ?>
            </div>
          <!-- password & confirmpassword -->
           <div>
    <label for="password" class="block text-sm font-medium mb-1">Password</label>
    <input id="password" name="password" type="password" required minlength="5"
           placeholder="At least 5 characters" autocomplete="new-password"
           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    <p id="pw-error" class="text-red-600 text-sm mt-1">
        <?= htmlspecialchars($errors['password'] ?? '') ?>
    </p>
</div>

            <div>
    <label for="confirmpassword" class="block text-sm font-medium mb-1">Confirm Password</label>
    <input id="confirmpassword" name="confirmpassword" type="password" required
           placeholder="Confirm Password" autocomplete="new-password"
           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    <p id="confirm-error" class="text-red-600 text-sm mt-1">
        <?= htmlspecialchars($errors['confirmpassword'] ?? '') ?>
    </p>
</div>

            <button
                type="submit"
                class="w-full py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                Add User
            </button>

        </form>

    </div>
</div>
<script>
const pw      = document.getElementById('password');
const confirmPw = document.getElementById('confirmpassword');
const pwErr   = document.getElementById('pw-error');
const cfErr   = document.getElementById('confirm-error');

function checkPassword() {
    pwErr.textContent = (pw.value && pw.value.length < 5)
        ? 'Password must be at least 5 characters.' : '';
}

function checkConfirm() {
    cfErr.textContent = (confirmPw.value && pw.value !== confirmPw.value)
        ? 'Passwords do not match.' : '';
}

pw.addEventListener('input', () => { checkPassword(); checkConfirm(); });
confirmPw.addEventListener('input', checkConfirm);

pw.form.addEventListener('submit', (e) => {
    checkPassword();
    checkConfirm();
    if (pwErr.textContent || cfErr.textContent) e.preventDefault();
});
</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>