<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>

<section class="flex justify-center items-start min-h-screen bg-gray-100 py-10 px-4">
    <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mb-6">

        <h2 class="text-4xl text-center font-bold mb-4">Edit Job Listing</h2>

        <form method="POST" action="/WS03/Public/listings/<?= $listing->id ?>">
            <input type="hidden" name="_method" value="PUT">

            <!-- Job Info Section -->
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">Job Info</h2>
            <?php if (isset($errors)) : ?>
                <?php foreach ($errors as $error) : ?>
                    <div class="message bg-red-100 my-3"><?= $error ?></div>
                <?php endforeach; ?>
            <?php endif; ?>

            <div class="mb-4">
                <input
                    type="text"
                    name="title"
                    placeholder="Job Title"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->title ?? '' ?>" />
            </div>

            <div class="mb-4">
                <textarea
                    name="description"
                    placeholder="Job Description"
                    rows="4"
                    class="w-full px-4 py-2 border rounded focus:outline-none"><?= $listing->description ?? '' ?></textarea>
            </div>

            <div class="mb-4">
                <input
                    type="text"
                    name="salary"
                    placeholder="Annual Salary"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->salary ?? '' ?>" />
            </div>

            <div class="mb-4">
                <input
                    type="text"
                    name="requirements"
                    placeholder="Requirements"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->requirements ?? '' ?>" />
            </div>

            <div class="mb-4">
                <input
                    type="text"
                    name="tags"
                    placeholder="Tags"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->tags ?? '' ?>" />
            </div>


            <!-- Company Info & Location Section -->
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">Company Info &amp; Location</h2>

            <div class="mb-4">
                <input
                    type="text"
                    name="company"
                    placeholder="Company Name"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->company ?? '' ?>" />
            </div>

            <div class="mb-4">
                <input
                    type="text"
                    name="address"
                    placeholder="Address"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->address ?? '' ?>" />
            </div>

            <div class="mb-4">
                <input
                    type="text"
                    name="city"
                    placeholder="City"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->city ?? '' ?>" />
            </div>

            <div class="mb-4">
                <input
                    type="text"
                    name="state"
                    placeholder="State"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->state ?? '' ?>" />
            </div>

            <div class="mb-4">
                <input
                    type="text"
                    name="phone"
                    placeholder="Phone"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->phone ?? '' ?>" />
            </div>

            <div class="mb-4">
                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->email ?? '' ?>" />
            </div>

            <div>

                <div>
                    <button
                        type="submit"
                        class="w-full text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                        style="background-color: #1a5c38;">
                        Save
                    </button>

                    <a href="/WS03/Public/listings"
                        class="block w-full text-center bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded mt-2" style="color: #ffffff;">
                        Cancel
                    </a>
                </div>
            </div>

        </form>
    </div>
</section>

<?php loadPartial('footer'); ?>