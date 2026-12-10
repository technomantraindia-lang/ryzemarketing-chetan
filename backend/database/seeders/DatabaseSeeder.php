<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ryzemarketing.in'],
            [
                'name' => 'Ryze Admin',
                'password' => Hash::make('Admin@123'),
                'is_admin' => true,
            ]
        );

        if (Portfolio::count() === 0) {
            Portfolio::insert([
                [
                    'title' => 'Doctor Engagement Input Programme',
                    'category' => 'personalised-inputs',
                    'category_label' => 'Gimmicks',
                    'short_description' => 'Purposeful promotional inputs designed to make professional brand communication more useful and memorable.',
                    'industry' => 'Pharmaceuticals & Healthcare',
                    'client_requirement' => 'Build a useful, brand-aligned promotional experience for doctor engagement.',
                    'our_solution' => 'Customised doctor inputs, desk accessories and communication-ready kits.',
                    'execution' => 'Concept, product selection, customisation, quality checks and coordinated delivery.',
                    'image_path' => 'uploads/portfolios/sample-doctor-inputs.png',
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Premium Corporate Gift Collection',
                    'category' => 'corporate-gifting',
                    'category_label' => 'Corporate Gifting',
                    'short_description' => 'Thoughtfully curated gift sets that carry a consistent brand experience from selection to delivery.',
                    'industry' => 'Corporate & B2B',
                    'client_requirement' => 'Create premium, practical gifts for important business relationships.',
                    'our_solution' => 'Curated hampers with coordinated products, packaging and brand customisation.',
                    'execution' => 'Product curation, packaging development, personalisation and delivery coordination.',
                    'image_path' => 'uploads/portfolios/sample-corporate-gifting.png',
                    'is_active' => true,
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Brand Experience at an Exhibition',
                    'category' => 'events-exhibitions',
                    'category_label' => 'Events & Exhibitions',
                    'short_description' => 'Impactful exhibition environments designed to bring the brand, audience and experience together.',
                    'industry' => 'Events & Exhibitions',
                    'client_requirement' => 'Create a high-visibility exhibition presence that supports visitor engagement.',
                    'our_solution' => 'Experience-led stall design, branded touchpoints and event merchandise.',
                    'execution' => 'Conceptualisation, fabrication, coordination, installation and on-ground support.',
                    'image_path' => 'uploads/portfolios/sample-events.png',
                    'is_active' => true,
                    'sort_order' => 3,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Integrated Brand Communication Kit',
                    'category' => 'branding-marketing',
                    'category_label' => 'Branding & Marketing',
                    'short_description' => 'Creative campaign assets that keep every brand touchpoint clear, consistent and memorable.',
                    'industry' => 'Branding & Marketing',
                    'client_requirement' => 'Build a consistent visual language across campaign and communication assets.',
                    'our_solution' => 'Campaign creatives, branded collateral and coordinated visual communication.',
                    'execution' => 'Creative direction, design development, revisions and production-ready delivery.',
                    'image_path' => 'uploads/portfolios/sample-branding.png',
                    'is_active' => true,
                    'sort_order' => 4,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (Blog::count() === 0) {
            Blog::insert([
                [
                    'title' => 'How Thoughtful Corporate Gifting Strengthens B2B Relationships',
                    'slug' => 'how-thoughtful-corporate-gifting-strengthens-b2b-relationships',
                    'category' => 'Corporate Gifting',
                    'author' => 'Ryze Marketing',
                    'excerpt' => 'Discover how well-curated, brand-aligned corporate gifts build lasting goodwill with clients, partners, and employees.',
                    'content' => "Corporate gifting is no longer just a festive formality — it is a strategic brand touchpoint.\n\nWhen businesses choose gifts that combine daily utility with refined presentation, every interaction reinforces brand recall. From executive desk sets to custom welcome hampers, thoughtful curation shows genuine appreciation.\n\nAt Ryze Marketing, we help organisations design end-to-end gifting programmes with consistent branding, quality checks, and reliable pan-India delivery.",
                    'image_path' => 'uploads/blogs/sample-blog-gifting.png',
                    'is_published' => true,
                    'published_at' => now()->subDays(3),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Designing Interactive Pharma Gimmicks That Doctors Remember',
                    'slug' => 'designing-interactive-pharma-gimmicks-that-doctors-remember',
                    'category' => 'Gimmicks',
                    'author' => 'Ryze Marketing',
                    'excerpt' => 'Learn how interactive 3D, die-cut, and utility-driven promotional inputs help healthcare brands stand out in clinic visits.',
                    'content' => "In pharmaceutical marketing, standing out during brief doctor interactions requires creativity backed by clinical relevance.\n\nInteractive print gimmicks — such as pop-up visualizers, pull-out anatomical cards, and sleek consultation desk utilities — transform scientific messaging into memorable tactile experiences.\n\nOur team works closely with product managers to craft compliant, high-impact doctor inputs tailored to each therapy area.",
                    'image_path' => 'uploads/blogs/sample-blog-gimmicks.png',
                    'is_published' => true,
                    'published_at' => now()->subDay(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
        $this->call(SolutionSeeder::class);
    }
}
