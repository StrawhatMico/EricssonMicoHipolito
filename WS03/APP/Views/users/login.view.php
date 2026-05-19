<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>

<section class="flex justify-center items-start min-h-screen bg-gray-100 py-10 px-4">
    <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mb-6">

        <h2 class="text-4xl text-center font-bold mb-4">Login</h2>

        <?php if (isset($errors)) : ?>
            <?php foreach ($errors as $error) : ?>
                <div class="message bg-red-100 p-3 my-3"><?= $error ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <form method="POST" action="/WS03/Public/auth/login">

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Email Address"
                    class="w-full px-4 py-2 border rounded focus:outline-none"
                    value="<?= $user['email'] ?? '' ?>" />
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    class="w-full px-4 py-2 border rounded focus:outline-none" />
            </div>

            <div>
                <button
                    type="submit"
                    class="w-full text-white font-bold py-2 px-4 rounded focus:outline-none"
                    style="background-color: #1a5c38;">
                    Login
                </button>
            </div>

            <p class="mt-4 text-center text-gray-600">
                Don't have an account?
                <a href="/WS03/Public/auth/register" class="text-blue-600 hover:underline">Register</a>
            </p>

        </form>
    </div>
</section>

<?php loadPartial('footer'); ?>