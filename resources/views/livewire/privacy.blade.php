<div>
    <x-frontend.header-block :title="$title" />

    <section class="max-w-4xl p-6 mx-auto text-gray-600 bg-white dark:bg-gray-900 dark:text-gray-400 sm:p-12">
        <div class="prose prose-lg max-w-none dark:prose-invert">
            <div class="mb-8 text-center">
                <p class="text-lg text-gray-600 dark:text-gray-400">Last updated: {{ date('F j, Y') }}</p>
            </div>

            <div class="p-6 mb-8 rounded-lg bg-teal-50 dark:bg-teal-900/20">
                <p class="text-teal-800 dark:text-teal-200">
                    At BookShare, we are committed to protecting your privacy and ensuring the security of your personal information. 
                    This Privacy Policy explains how we collect, use, and safeguard your data when you use our book sharing platform.
                </p>
            </div>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">1. Information We Collect</h2>
            
            <h3 class="mt-6 mb-3 text-xl font-semibold text-gray-900 dark:text-white">Personal Information</h3>
            <p>When you create an account on BookShare, we collect:</p>
            <ul class="mt-3 space-y-2 list-disc list-inside">
                <li>Name and contact information</li>
                <li>Email address</li>
                <li>Profile information (reading preferences, location for book exchanges)</li>
                <li>Communication preferences</li>
            </ul>

            <h3 class="mt-6 mb-3 text-xl font-semibold text-gray-900 dark:text-white">Book Sharing Information</h3>
            <p>To facilitate book exchanges, we collect:</p>
            <ul class="mt-3 space-y-2 list-disc list-inside">
                <li>Books you list for sharing</li>
                <li>Book condition and availability</li>
                <li>Exchange history and preferences</li>
                <li>Location data for local exchanges (with your permission)</li>
            </ul>

            <h3 class="mt-6 mb-3 text-xl font-semibold text-gray-900 dark:text-white">Community Interaction Data</h3>
            <p>When you participate in our community features:</p>
            <ul class="mt-3 space-y-2 list-disc list-inside">
                <li>Forum posts and discussions</li>
                <li>Book reviews and ratings</li>
                <li>Reading group participation</li>
                <li>Messages with other members</li>
            </ul>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">2. How We Use Your Information</h2>
            <ul class="space-y-2 list-disc list-inside">
                <li>Facilitate book exchanges between members</li>
                <li>Connect you with readers in your area</li>
                <li>Personalize your reading recommendations</li>
                <li>Enable community discussions and reading groups</li>
                <li>Send important service updates and notifications</li>
                <li>Improve our platform and user experience</li>
                <li>Ensure the safety and integrity of our community</li>
            </ul>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">3. Information Sharing</h2>
            <p>We respect your privacy and only share information as follows:</p>
            <ul class="mt-3 space-y-2 list-disc list-inside">
                <li><strong>With other members:</strong> Basic profile information and book listings are visible to facilitate exchanges</li>
                <li><strong>Service providers:</strong> We use trusted partners for hosting, analytics, and communication services</li>
                <li><strong>Legal requirements:</strong> When required by law or to protect our rights and safety</li>
            </ul>
            <p class="mt-3">We never sell your personal information to third parties.</p>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">4. Data Security</h2>
            <p>We implement appropriate security measures to protect your information:</p>
            <ul class="mt-3 space-y-2 list-disc list-inside">
                <li>Encryption of sensitive data</li>
                <li>Secure server infrastructure</li>
                <li>Regular security assessments</li>
                <li>Limited access to personal information</li>
            </ul>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">5. Your Rights</h2>
            <p>You have the right to:</p>
            <ul class="mt-3 space-y-2 list-disc list-inside">
                <li>Access and download your personal data</li>
                <li>Correct inaccurate information</li>
                <li>Delete your account and associated data</li>
                <li>Opt-out of marketing communications</li>
                <li>Export your reading history and community contributions</li>
            </ul>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">6. Cookies and Tracking</h2>
            <p>We use cookies to:</p>
            <ul class="mt-3 space-y-2 list-disc list-inside">
                <li>Remember your preferences and login sessions</li>
                <li>Analyze platform usage to improve our service</li>
                <li>Provide personalized book recommendations</li>
            </ul>
            <p class="mt-3">You can control cookie settings through your browser preferences.</p>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">7. Children's Privacy</h2>
            <p>BookShare is intended for users aged 13 and above. We do not knowingly collect information from children under 13. If we become aware of such collection, we will take steps to delete the information.</p>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">8. Changes to This Policy</h2>
            <p>We may update this Privacy Policy to reflect changes in our practices. We will notify you of significant changes and indicate the effective date at the top of this policy.</p>

            <h2 class="mt-8 mb-4 text-2xl font-bold text-gray-900 dark:text-white">9. Contact Us</h2>
            <p>If you have questions about this Privacy Policy or your data, please contact us at:</p>
            <div class="p-4 mt-3 rounded-lg bg-gray-50 dark:bg-gray-800">
                <p class="font-semibold">Email: privacy@bookshare.com</p>
                <p>We typically respond within 2-3 business days.</p>
            </div>

            <div class="p-6 mt-12 rounded-lg bg-gray-50 dark:bg-gray-800">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    By using BookShare, you acknowledge that you have read and understood this Privacy Policy 
                    and agree to the collection and use of your information as described herein.
                </p>
            </div>
        </div>
    </section>
</div>