<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Review;
use App\Models\Coupon;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@digivault.com'], [
            'name' => 'Admin',
            'phone' => '+92 300 0000000',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'is_blocked' => false,
            'referral_code' => 'ADMIN001',
        ]);

        $ali = User::updateOrCreate(['email' => 'ali@example.com'], [
            'name' => 'Ali Khan',
            'phone' => '+92 300 1112233',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'is_blocked' => false,
            'referral_code' => 'ALI2024',
        ]);

        $cats = [
            ['name' => 'HTML Templates', 'slug' => 'templates', 'icon' => '🎨'],
            ['name' => 'Scripts & Tools', 'slug' => 'scripts', 'icon' => '⚙️'],
            ['name' => 'E-Books & PDFs', 'slug' => 'ebooks', 'icon' => '📚'],
            ['name' => 'UI Kits', 'slug' => 'ui-kits', 'icon' => '🧩'],
            ['name' => 'Code Snippets', 'slug' => 'code', 'icon' => '💻'],
            ['name' => 'Mini Courses', 'slug' => 'courses', 'icon' => '🎓'],
        ];
        foreach ($cats as $i => $c) {
            Category::updateOrCreate(['slug' => $c['slug']], array_merge($c, ['is_active' => true, 'sort_order' => $i + 1]));
        }

        $products = [
            ['slug' => 'saas-landing-page-kit', 'cat' => 'templates', 'title' => 'SaaS Landing Page Kit', 'price' => 2499, 'compare' => 3999, 'badge' => 'Hot', 'feat' => true, 'desc' => 'Modern SaaS landing with 8 sections.'],
            ['slug' => 'python-bulk-image-optimizer', 'cat' => 'scripts', 'title' => 'Python Bulk Image Optimizer', 'price' => 1299, 'badge' => 'New', 'feat' => true, 'desc' => 'Compress thousands of images.'],
            ['slug' => 'mastering-tailwind-css-2025', 'cat' => 'ebooks', 'title' => 'Mastering Tailwind CSS 2025', 'price' => 999, 'feat' => true, 'desc' => '280-page complete guide.'],
            ['slug' => 'neon-dashboard-components', 'cat' => 'ui-kits', 'title' => 'Neon Dashboard Components', 'price' => 3499, 'badge' => 'Popular', 'feat' => true, 'desc' => '50+ admin components.'],
            ['slug' => 'react-auth-boilerplate', 'cat' => 'code', 'title' => 'React Auth Boilerplate', 'price' => 1799, 'desc' => 'JWT auth with Next.js.'],
            ['slug' => 'build-rest-api-with-node', 'cat' => 'courses', 'title' => 'Build REST API with Node', 'price' => 2999, 'desc' => 'Video course + source code.'],
        ];
        foreach ($products as $p) {
            Product::updateOrCreate(['slug' => $p['slug']], [
                'category_id' => Category::where('slug', $p['cat'])->value('id') ?? 1,
                'title' => $p['title'],
                'description' => $p['desc'],
                'price' => $p['price'],
                'compare_price' => $p['compare'] ?? null,
                'badge' => $p['badge'] ?? null,
                'is_featured' => $p['feat'] ?? false,
                'is_active' => true,
                'license' => 'Commercial',
                'sales_count' => rand(5, 40),
                'file_size' => '2 MB',
                'file_format' => 'ZIP',
            ]);
        }

        // Sample reviews
        $firstProduct = Product::first();
        if ($firstProduct && $ali) {
            Review::updateOrCreate(
                ['product_id' => $firstProduct->id, 'user_id' => $ali->id],
                ['rating' => 5, 'comment' => 'Excellent product, clean code and easy to customize!', 'is_approved' => true]
            );
        }

        
        Coupon::updateOrCreate(['code' => 'SAVE10'], [
            'type' => 'percent', 'value' => 10, 'min_order' => 0,
            'max_uses' => 100, 'is_active' => true,
        ]);

        foreach ([
            'bank_name' => 'HBL — Habib Bank Limited',
            'account_title' => 'DigiVault Digital Products',
            'account_number' => '1234-5678901-23',
            'iban' => 'PK36HABB0012345678901234',
            'branch_code' => '1234',
            'whatsapp' => '+92 300 1234567',
            'support_email' => 'support@digivault.com',
            'jazzcash_number' => '0300-1234567',
            'jazzcash_name' => 'DigiVault',
            'easypaisa_number' => '0300-7654321',
            'easypaisa_name' => 'DigiVault',
            'affiliate_commission_rate' => '10',
        ] as $k => $v) {
            Setting::set($k, $v);
        }

        
        Page::updateOrCreate(['slug' => 'terms'], [
            'title' => 'Terms of Service', 'content' => '<p>Replace with your terms for SourceWrap.</p>',
            'is_published' => true, 'show_in_footer' => true, 'sort_order' => 1,
        ]);
        Page::updateOrCreate(['slug' => 'privacy'], [
            'title' => 'Privacy Policy', 'content' => '<p>Replace with your privacy policy.</p>',
            'is_published' => true, 'show_in_footer' => true, 'sort_order' => 2,
        ]);
        Page::updateOrCreate(['slug' => 'refund'], [
            'title' => 'Refund Policy', 'content' => '<p>Digital products are non-refundable after download unless required by law.</p>',
            'is_published' => true, 'show_in_footer' => true, 'sort_order' => 3,
        ]);
        Page::updateOrCreate(['slug' => 'faq'], [
            'title' => 'FAQ', 'content' => '<h3>How do I pay?</h3><p>Transfer to our bank account from any bank, JazzCash or EasyPaisa, then upload receipt.</p><h3>When do I get the file?</h3><p>After admin verifies payment.</p>',
            'is_published' => true, 'show_in_footer' => true, 'show_in_nav' => true, 'sort_order' => 4,
        ]);
        Page::updateOrCreate(['slug' => 'how-it-works'], [
            'title' => 'How It Works', 'content' => '<ol><li>Register & choose products</li><li>Pay to our bank account</li><li>Upload receipt</li><li>Download after approval</li></ol>',
            'is_published' => true, 'show_in_footer' => true, 'show_in_nav' => true, 'sort_order' => 5,
        ]);

        Setting::set('site_name', 'SourceWrap');
        Setting::set('usd_to_pkr', '278');
        Setting::set('show_usd', '1');
        Setting::set('site_tagline', 'Premium digital products store');
        Setting::set('footer_text', 'Built for creators and developers.');
        Setting::set('mail_from_name', 'SourceWrap');

        $this->command?->info('Seeded! Admin: admin@digivault.com / password | User: ali@example.com / password');
    }
}
