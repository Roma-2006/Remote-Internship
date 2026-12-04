
<?php

include __DIR__ . '/../layouts/header.php';
$baseUrl = rtrim(BASE_URL, '/');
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
                    placeholder="Phone Number"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="profile_pic" class="form-label">Profile Image</label>
                    <input type="file" id="profile_pic" name="profile_pic" accept="image/png,image/jpeg"
       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
<div class="text-red-600 text-sm">
    <?= htmlspecialchars($errors['profile_pic'] ?? '') ?>
</div>

                      </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Date of Birth
                </label>

                <div class="grid grid-cols-3 gap-3">

                    <select name="birth_day" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="" selected disabled hidden>Day</option>
                        <?php for ($d = 1; $d <= 31; $d++) { ?>
                            <option value="<?= $d ?>"><?= $d ?></option>
                        <?php }; ?>
                    </select>

                    <select name="birth_month" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="" selected disabled hidden>Month</option>
                        <?php
                        $months = ['January', 'February', 'March', 'April', 'May', 'June',
                                   'July', 'August', 'September', 'October', 'November', 'December'];
                        foreach ($months as $i => $month){
                        ?>
                            <option value="<?= $i + 1 ?>"><?= $month ?></option>
                        <?php }; ?>
                    </select>

                    <select name="birth_year" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="" selected disabled hidden>Year</option>
                        <?php for ($y = date('Y'); $y >= date('Y') - 100; $y--){ ?>
                            <option value="<?= $y ?>"><?= $y ?></option>
                        <?php }; ?>
                    </select>

                </div>
            </div>

            <div>
                <label for="gender" class="block text-sm font-medium mb-1">
                    Gender
                </label>

                <select id="gender" name="gender" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" selected disabled hidden>-</option>
                    <option value="Female">Female</option>
                    <option value="Male">Male</option>
                </select>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>

                <input type="email" id="email" required placeholder="Enter your email" name="email" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <?php if (!empty($errors['email'])): ?>
    <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['email']) ?></p>
<?php endif; ?>
            </div>

            <div>
                <label for="role" class="block text-sm font-medium mb-1">
                    User Role
                </label>

               <select id="role" name="role" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    <option value="" selected disabled hidden>-</option>
    <option value="admin">Admin</option>
    <option value="company">Company</option>
    <option value="candidate">Candidate</option>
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
                    placeholder="Username"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <?php if (!empty($errors['username'])): ?>
    <p class="text-red-600 text-sm mt-1"><?= htmlspecialchars($errors['username']) ?></p>
<?php endif; ?>
                </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">
                    Password
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Password"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="confirmpassword" class="block text-sm font-medium mb-1">Confirm Password</label>

                <input type="password" id="confirmpassword" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required placeholder="Confirm Password" name="confirmpassword">

            </div>

            <button
                type="submit"
                class="w-full py-2 px-4 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                Add User
            </button>

        </form>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
