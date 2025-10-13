<div>
    <x-frontend.header-block :title="$title" />

    <section class="max-w-4xl p-6 mx-auto text-gray-600 bg-white dark:bg-gray-900 dark:text-gray-400 sm:p-12">
        <div class="prose prose-lg max-w-none dark:prose-invert">
            <div class="mb-8 text-center">
                <p class="text-lg text-gray-600 dark:text-gray-400">Last updated: {{ date('F j, Y') }}</p>
            </div>

            <div class="p-6 mb-8 rounded-lg bg-amber-50 dark:bg-amber-900/20">
                <p class="text-amber-800 dark:text-amber-200">
                    Welcome to BookShare! These terms govern your use of our book sharing platform. 
                    Please read them carefully before using our services.
                </p>
            </div>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">1. Acceptance of Terms</h2>
            <p>
                By accessing or using BookShare, you agree to be bound by these Terms and Conditions. 
                If you disagree with any part of these terms, you may not access our platform.
            </p>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">2. BookShare Service</h2>
            <p>BookShare is a platform that enables:</p>
            <ul class="mt-3 space-y-2 list-disc list-inside">
                <li>Sharing of physical books between members</li>
                <li>Community discussions about books and reading</li>
                <li>Formation of reading groups and book clubs</li>
                <li>Exchange of book recommendations and reviews</li>
            </ul>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">3. User Accounts</h2>
            <h3 class="mt-6 mb-3 text-xl font-semibold text-gray-900 dark:text-white">Eligibility</h3>
            <p>You must be at least 13 years old to use BookShare. By creating an account, you represent that you meet this requirement.</p>

            <h3 class="mt-6 mb-3 text-xl font-semibold text-gray-900 dark:text-white">Account Responsibilities</h3>
            <ul class="space-y-2 list-disc list-inside">
                <li>Provide accurate and complete registration information</li>
                <li>Maintain the security of your password</li>
                <li>Promptly update any changes to your information</li>
                <li>Accept responsibility for all activities under your account</li>
            </ul>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">4. Book Sharing Guidelines</h2>
            <h3 class="mt-6 mb-3 text-xl font-semibold text-gray-900 dark:text-white">Listing Books</h3>
            <ul class="space-y-2 list-disc list-inside">
                <li>Accurately describe book condition</li>
                <li>Only list books you have legal rights to share</li>
                <li>Update availability status promptly</li>
                <li>No prohibited content (see Section 5)</li>
            </ul>

            <h3 class="mt-6 mb-3 text-xl font-semibold text-gray-900 dark:text-white">Exchanges</h3>
            <ul class="space-y-2 list-disc list-inside">
                <li>Members arrange exchanges directly</li>
                <li>BookShare facilitates connections but is not party to exchanges</li>
                <li>Users are responsible for shipping or meeting arrangements</li>
                <li>Report any issues with exchanges through our platform</li>
            </ul>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">5. Prohibited Content and Conduct</h2>
            <p>You may not use BookShare to:</p>
            <ul class="space-y-2 list-disc list-inside">
                <li>Share illegal or pirated materials</li>
                <li>List books you don't own or have rights to distribute</li>
                <li>Engage in commercial sales without authorization</li>
                <li>Harass, threaten, or intimidate other members</li>
                <li>Post false or misleading information</li>
                <li>Share explicit or inappropriate content</li>
                <li>Violate intellectual property rights</li>
            </ul>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">6. Community Guidelines</h2>
            <p>Our community thrives on respect and shared love of reading:</p>
            <ul class="space-y-2 list-disc list-inside">
                <li>Be respectful in all communications</li>
                <li>Provide honest book reviews and ratings</li>
                <li>Respect diverse opinions and reading preferences</li>
                <li>Keep discussions book-focused and constructive</li>
                <li>Report inappropriate behavior to our moderation team</li>
            </ul>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">7. Intellectual Property</h2>
            <h3 class="mt-6 mb-3 text-xl font-semibold text-gray-900 dark:text-white">Your Content</h3>
            <p>You retain ownership of the books you share and content you create. By using BookShare, you grant us a license to display and distribute your shared book information to facilitate exchanges.</p>

            <h3 class="mt-6 mb-3 text-xl font-semibold text-gray-900 dark:text-white">Platform Content</h3>
            <p>All BookShare platform content, features, and functionality are owned by BookShare and are protected by international copyright and intellectual property laws.</p>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">8. Limitation of Liability</h2>
            <p>BookShare provides a platform for book sharing but is not responsible for:</p>
            <ul class="space-y-2 list-disc list-inside">
                <li>Condition of books exchanged between members</li>
                <li>Shipping damages or losses</li>
                <li>Personal meetings between members</li>
                <li>Content of member communications</li>
                <li>Disputes between members</li>
            </ul>
            <p class="mt-3">Users participate in exchanges at their own risk.</p>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">9. Termination</h2>
            <p>We may suspend or terminate your account if you violate these terms. You may delete your account at any time through your account settings.</p>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">10. Changes to Terms</h2>
            <p>We may update these terms from time to time. Continued use of BookShare after changes constitutes acceptance of the new terms.</p>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">11. Contact Information</h2>
            <p>For questions about these terms, please contact us:</p>
            <div class="p-4 mt-3 rounded-lg bg-gray-50 dark:bg-gray-800">
                <p class="font-semibold">Email: terms@bookshare.com</p>
                <p>We aim to respond to all inquiries within 3 business days.</p>
            </div>

            <div class="p-6 mt-12 rounded-lg bg-gray-50 dark:bg-gray-800">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    By using BookShare, you acknowledge that you have read, understood, and agree to be bound 
                    by these Terms and Conditions. Happy reading and sharing!
                </p>
            </div>
        </div>
    </section>
</div>