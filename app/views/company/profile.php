
<?php

include __DIR__ . '/../layouts/header.php';

class User {

    public $name;
    public $email;
    public $role;
    public $phone;

    public function __construct($name, $email, $role, $phone) {
        $this->name = $name;
        $this->email = $email;
        $this->role = $role;
        $this->phone = $phone;
    }

}

$user = new User('Sara Ahmed', 'sara@gmail.com', 'Company', '01112345678');

?>

<div class="max-w-3xl mx-auto mt-10 mb-10">

    <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-8">

        <h1 class="text-2xl font-bold text-gray-800 mb-8">
            My Profile
        </h1>

        <div class="flex items-center gap-5 mb-8">

            <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-3xl font-bold">
                <?php echo strtoupper(substr($user->name, 0, 1)); ?>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    <?php echo htmlspecialchars($user->name); ?>
                </h2>

                <p class="text-gray-500">
                    <?php echo htmlspecialchars($user->role); ?>
                </p>
            </div>

        </div>

        <div class="space-y-5">

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Full Name
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?php echo htmlspecialchars($user->name); ?>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Email Address
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?php echo htmlspecialchars($user->email); ?>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Phone
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?php echo htmlspecialchars($user->phone); ?>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Account Role
                </label>

                <div class="bg-gray-50 border rounded-lg p-3">
                    <?php echo htmlspecialchars($user->role); ?>
                </div>
            </div>

        </div>

        <div class="flex flex-wrap gap-3 mt-8">

            <a href="<?= BASE_URL ?>company/change_password"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                Change Password
            </a>

        </div>

    </div>

</div>

</body>
</html>
