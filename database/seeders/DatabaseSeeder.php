<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CommissionSetting;
use App\Models\Design;
use App\Models\DesignFile;
use App\Models\Faq;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = ['manage users', 'manage vendors', 'review designs', 'manage orders', 'manage withdrawals', 'manage settings', 'manage commissions', 'manage roles'];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $vendorRole = Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        $buyerRole = Role::firstOrCreate(['name' => 'buyer', 'guard_name' => 'web']);
        $adminRole->syncPermissions($permissions);

        $admin = User::firstOrCreate(['email' => 'admin@stitched.local'], ['name' => 'TexMela Admin', 'password' => Hash::make('password')]);
        $admin->assignRole($adminRole);
        Wallet::firstOrCreate(['vendor_id' => $admin->id]);

        $vendor = User::firstOrCreate(['email' => 'studio@stitched.local'], ['name' => 'Aari Atelier', 'password' => Hash::make('password')]);
        $vendor->assignRole($vendorRole);
        VendorProfile::updateOrCreate(['user_id' => $vendor->id], ['store_name' => 'Aari Atelier', 'slug' => 'aari-atelier', 'bio' => 'Contemporary embroidery art for modern makers.', 'status' => 'approved', 'approved_at' => now()]);
        Wallet::firstOrCreate(['vendor_id' => $vendor->id]);

        $secondVendor = User::firstOrCreate(['email' => 'atelier@stitched.local'], ['name' => 'Thread & Terra', 'password' => Hash::make('password')]);
        $secondVendor->assignRole($vendorRole);
        VendorProfile::updateOrCreate(['user_id' => $secondVendor->id], ['store_name' => 'Thread & Terra', 'slug' => 'thread-and-terra', 'bio' => 'Earth-toned motifs and modern heirloom patterns.', 'status' => 'approved', 'approved_at' => now()]);
        Wallet::firstOrCreate(['vendor_id' => $secondVendor->id]);

        $buyer = User::firstOrCreate(['email' => 'buyer@stitched.local'], ['name' => 'Demo Buyer', 'password' => Hash::make('password')]);
        $buyer->assignRole($buyerRole);

        $categories = $this->seedCategories();

        $category = $categories['floral-botanicals'];
        $design = Design::firstOrCreate(['slug' => 'saffron-garden-set'], ['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Saffron Garden Set', 'slug' => 'saffron-garden-set', 'description' => 'A premium floral embroidery collection for festive garments.', 'price' => 499, 'compare_at_price' => 699, 'cover_image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80', 'status' => 'approved', 'approved_at' => now()]);
        $this->seedFiles($design);

        $demoDesigns = [
            ['slug' => 'monsoon-paisley-set', 'category_slug' => 'borders-motifs', 'vendor_id' => $vendor->id, 'title' => 'Monsoon Paisley Set', 'description' => 'Rhythmic paisley motifs designed for statement borders and festive hems.', 'price' => 349, 'compare_at_price' => 499, 'cover_image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=800&q=80'],
            ['slug' => 'pearl-vine-neckline', 'category_slug' => 'neck-blouse', 'vendor_id' => $vendor->id, 'title' => 'Pearl Vine Neckline', 'description' => 'Elegant vine placement with a couture finish for neck and blouse panels.', 'price' => 299, 'compare_at_price' => 399, 'cover_image' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=800&q=80'],
            ['slug' => 'gardenia-border-pack', 'category_slug' => 'bulk-collections', 'vendor_id' => $vendor->id, 'title' => 'Gardenia Border Pack', 'description' => 'A versatile repeat-ready border pack for creators working at scale.', 'price' => 699, 'compare_at_price' => 899, 'cover_image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=800&q=80'],
            ['slug' => 'indigo-lotus-butta', 'category_slug' => 'floral-botanicals', 'vendor_id' => $secondVendor->id, 'title' => 'Indigo Lotus Butta', 'description' => 'A refined lotus butta set in a calm indigo palette for contemporary silhouettes.', 'price' => 449, 'compare_at_price' => 599, 'cover_image' => 'https://images.unsplash.com/photo-1583744946564-b52ac1c389c8?auto=format&fit=crop&w=800&q=80'],
            ['slug' => 'rust-leaf-repeat', 'category_slug' => 'borders-motifs', 'vendor_id' => $secondVendor->id, 'title' => 'Rust Leaf Repeat', 'description' => 'A warm botanical repeat for borders, cuffs and statement panels.', 'price' => 279, 'compare_at_price' => 369, 'cover_image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80'],
        ];

        foreach ($demoDesigns as $item) {
            $itemCategory = $categories[$item['category_slug']] ?? null;
            $demo = Design::firstOrCreate(['slug' => $item['slug']], ['vendor_id' => $item['vendor_id'], 'category_id' => $itemCategory?->id, 'title' => $item['title'], 'slug' => $item['slug'], 'description' => $item['description'], 'price' => $item['price'], 'compare_at_price' => $item['compare_at_price'], 'cover_image' => $item['cover_image'], 'status' => 'approved', 'approved_at' => now()]);
            $this->seedFiles($demo);
        }

        CommissionSetting::firstOrCreate(['name' => 'Default marketplace commission'], ['rate' => 10, 'type' => 'percentage', 'is_active' => true]);
        $this->seedFaqs();
    }

    private function seedCategories(): array
    {
        $parents = [
            'embroidery-designs' => ['name' => 'Embroidery Designs', 'slug' => 'embroidery-designs', 'description' => 'Machine-ready embroidery designs for every creative project.', 'image_path' => 'https://images.unsplash.com/photo-1601370690183-1c7796ecec61?auto=format&fit=crop&w=900&q=85', 'is_active' => true, 'sort_order' => 10],
            'textile-designs' => ['name' => 'Textile Designs', 'slug' => 'textile-designs', 'description' => 'Prints, repeats and textile artwork for modern makers.', 'image_path' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=900&q=85', 'is_active' => true, 'sort_order' => 20],
            'design-bundles' => ['name' => 'Design Bundles', 'slug' => 'design-bundles', 'description' => 'Curated collections and commercial-ready packs.', 'image_path' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=85', 'is_active' => true, 'sort_order' => 30],
        ];

        $parentModels = [];
        foreach ($parents as $slug => $data) {
            $parentModels[$slug] = Category::updateOrCreate(['slug' => $slug], $data);
        }

        $children = [
            ['parent' => 'embroidery-designs', 'name' => 'Floral & Botanicals', 'slug' => 'floral-botanicals', 'description' => 'Organic motifs and expressive florals.'],
            ['parent' => 'embroidery-designs', 'name' => 'Neck & Blouse', 'slug' => 'neck-blouse', 'description' => 'Statement placements for couture silhouettes.'],
            ['parent' => 'embroidery-designs', 'name' => 'Borders & Motifs', 'slug' => 'borders-motifs', 'description' => 'Versatile borders, buttas and repeat-ready motifs.'],
            ['parent' => 'embroidery-designs', 'name' => 'Bit & Butti', 'slug' => 'bit-butti', 'description' => 'Small motifs for elegant, repeat-ready placement.'],
            ['parent' => 'embroidery-designs', 'name' => 'Sequin & Zari', 'slug' => 'sequin-zari', 'description' => 'Sparkling sequin and zari-ready embroidery artwork.'],
            ['parent' => 'embroidery-designs', 'name' => 'Cording & Dori', 'slug' => 'cording-dori', 'description' => 'Cording, dori and dimensional surface work.'],
            ['parent' => 'embroidery-designs', 'name' => 'Patch & Applique', 'slug' => 'patch-applique', 'description' => 'Patch, applique and placement designs.'],
            ['parent' => 'embroidery-designs', 'name' => 'Logo & Monogram', 'slug' => 'logo-monogram', 'description' => 'Personalised logos, initials and monograms.'],
            ['parent' => 'textile-designs', 'name' => 'Lace & Border', 'slug' => 'lace-border', 'description' => 'Lace, trims and continuous border artwork.'],
            ['parent' => 'textile-designs', 'name' => 'Allover & Fabric', 'slug' => 'allover-fabric', 'description' => 'Repeat-ready artwork for fabric and allover layouts.'],
            ['parent' => 'textile-designs', 'name' => 'Traditional Motifs', 'slug' => 'traditional-motifs', 'description' => 'Heritage-inspired paisley and traditional motifs.'],
            ['parent' => 'textile-designs', 'name' => 'Digital Textile Prints', 'slug' => 'digital-textile-prints', 'description' => 'Contemporary digital prints for textile collections.'],
            ['parent' => 'textile-designs', 'name' => 'Kids & Cartoon', 'slug' => 'kids-cartoon', 'description' => 'Playful designs for kidswear and fun projects.'],
            ['parent' => 'design-bundles', 'name' => 'Bulk Collections', 'slug' => 'bulk-collections', 'description' => 'Curated packs for high-volume creators.'],
            ['parent' => 'design-bundles', 'name' => 'Design Bundles', 'slug' => 'bundle-packs', 'description' => 'Value packs organised by theme and technique.'],
            ['parent' => 'design-bundles', 'name' => 'Multi-size Packs', 'slug' => 'multi-size-packs', 'description' => 'Multiple hoop and size variations in one pack.'],
            ['parent' => 'design-bundles', 'name' => 'Seasonal Collections', 'slug' => 'seasonal-collections', 'description' => 'Festive and seasonal collections for every launch.'],
        ];

        $models = $parentModels;
        foreach ($children as $index => $data) {
            $parent = $parentModels[$data['parent']];
            $models[$data['slug']] = Category::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'parent_id' => $parent->id,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'is_active' => true,
                    'sort_order' => ($index + 1) * 10,
                ],
            );
        }

        return $models;
    }

    private function seedFiles(Design $design): void
    {
        foreach (['DST', 'PES', 'JEF'] as $format) {
            $path = 'demo/'.$design->slug.'.'.strtolower($format);
            Storage::disk('private')->put($path, 'TexMela demo embroidery file '.$format);
            DesignFile::updateOrCreate(['design_id' => $design->id, 'format' => $format], ['original_name' => $design->slug.'.'.strtolower($format), 'file_path' => $path, 'file_size' => Storage::disk('private')->size($path), 'is_active' => true]);
        }
    }

    private function seedFaqs(): void
    {
        if (Faq::query()->exists()) {
            return;
        }

        $faqs = [
            ['question' => 'What can I buy on TexMela?', 'answer' => 'TexMela is a marketplace for digital embroidery and textile designs. You can browse approved listings, check the included formats and download the purchased ZIP package after successful payment.'],
            ['question' => 'Which file formats are included with a design?', 'answer' => 'The included formats are shown on each design page. Vendors upload one ZIP package containing the machine files available for that design.'],
            ['question' => 'When will my download be available?', 'answer' => 'Your download becomes available after Razorpay confirms the payment as captured. Authorised, failed or cancelled payments do not unlock the download.'],
            ['question' => 'How do I start selling my own designs?', 'answer' => 'Create a buyer account and use the Become a seller option from your dashboard. Complete your vendor profile and KYC details, then submit your designs for admin review.'],
            ['question' => 'How long does design or KYC review take?', 'answer' => 'Every submission is reviewed by the TexMela admin team. You can see the current status in your dashboard, and approved or rejected submissions will show the relevant review update.'],
            ['question' => 'How do vendor earnings work?', 'answer' => 'After a payment is captured, the configured marketplace commission is credited to the admin account and the remaining vendor amount is credited to the vendor wallet.'],
            ['question' => 'How can a vendor request a withdrawal?', 'answer' => 'Once your KYC and bank details are approved, open Withdrawals from the vendor dashboard and submit a request from your available wallet balance.'],
            ['question' => 'How can I contact support?', 'answer' => 'Use the contact form on the Contact page or email support@stichhead.com. Include your order number or submission details when relevant so the team can help faster.'],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::create([...$faq, 'sort_order' => $index + 1, 'is_active' => true]);
        }
    }
}
