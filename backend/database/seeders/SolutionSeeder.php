<?php

namespace Database\Seeders;

use App\Models\Solution;
use Illuminate\Database\Seeder;

class SolutionSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            [
                'slug' => 'gimmicks',
                'title' => 'Gimmicks',
                'short_description' => 'Interactive promotional inputs — doctor inputs, pop-up & 3D gimmicks, pull-out reveals, and custom desk utilities.',
                'detail_heading' => 'Thoughtful Inputs That Make Every Brand Interaction Count',
                'detail_content' => "Our Gimmicks & Personalised Inputs are engineered to make brand communication tactile, memorable, and practical.\n\nFrom doctor desk utilities and patient engagement kits to interactive 3D pop-ups, die-cut visualizers, and sound-and-light launch gimmicks, every piece is custom-designed around your therapy area, message, and brand identity.",
                'highlights' => "Doctor Inputs & Medical Journals\nPop-up & 3D Interactive Gimmicks\nPull-out & Reveal Mechanisms\nDie-cut & Shape-based Desk Utilities\nPatient Engagement Kits",
                'image_path' => 'uploads/solutions/gimmicks.png',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'corporate-gifting',
                'title' => 'Corporate Gifting',
                'short_description' => 'Curated executive gift sets, custom hampers, employee welcome kits, festive boxes, and premium drinkware.',
                'detail_heading' => 'Thoughtfully Curated Corporate Gifts for Lasting Relationships',
                'detail_content' => "We design and deliver bespoke corporate gifting solutions for clients, employees, and business partners across India.\n\nEvery hamper and gift set combines everyday utility with refined packaging and crisp brand personalisation — from executive desk sets and insulated drinkware to festive boxes and onboarding kits.",
                'highlights' => "Executive Gift Sets\nCustom Gift Hampers\nEmployee Welcome & Onboarding Kits\nClient Appreciation Gifts\nFestive Gift Boxes & Pan-India Delivery",
                'image_path' => 'uploads/solutions/corporate-gifting.png',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'events-exhibitions',
                'title' => 'Events & Exhibitions',
                'short_description' => 'Exhibition stall design, booth essentials, conference gifting, event merchandise, and launch experiences.',
                'detail_heading' => 'High-Impact Exhibition & Event Experiences',
                'detail_content' => "From trade show booths to corporate conferences and product launches, we deliver end-to-end event branding and execution.\n\nOur team handles stall fabrication, booth essentials, delegate kits, event merchandise, and on-ground coordination so your brand commands attention on the floor.",
                'highlights' => "Custom Exhibition Stall Displays\nBooth Essentials & Standees\nConference & Delegate Gifting\nEvent Merchandise & Lanyards\nProduct Launch Experiences",
                'image_path' => 'uploads/solutions/events-exhibitions.png',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'branding-marketing',
                'title' => 'Branding & Marketing',
                'short_description' => 'Brand identity kits, campaign collateral, packaging & print, promotional branding, and brand experiences.',
                'detail_heading' => 'Cohesive Branding & Marketing Solutions That Stand Out',
                'detail_content' => "We help businesses build consistent, recognisable brand experiences across print, packaging, and promotional campaigns.\n\nWhether you need a complete brand identity kit, sales collateral, rigid packaging, or integrated campaign assets, our creative and production teams deliver print-ready excellence.",
                'highlights' => "Brand Identity Kits\nCampaign Collateral & Catalogues\nCustom Packaging & Commercial Print\nPromotional Branding Touchpoints\nDigital & Presentation Brand Assets",
                'image_path' => 'uploads/solutions/branding-marketing.png',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($defaults as $item) {
            Solution::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $gimmicks = Solution::where('slug', 'gimmicks')->first();
        if ($gimmicks && $gimmicks->items()->count() === 0) {
            $gimmicks->items()->createMany([
                [
                    'title' => 'Pop-up & 3D Gimmicks',
                    'description' => 'Creative pop-ups, multi-fold formats and 3D designs that make your brand stand out.',
                    'image_path' => 'uploads/solutions/items/popup-3d-gimmicks.png',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'title' => 'Pull-out & Reveal Gimmicks',
                    'description' => 'Interactive formats that reveal your brand message step by step.',
                    'image_path' => 'uploads/solutions/items/pullout-reveal-gimmicks.png',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'title' => 'Sound & Light Gimmicks',
                    'description' => 'Engaging inputs with audio and lighting effects that create instant attention.',
                    'image_path' => 'uploads/solutions/items/sound-light-gimmicks.png',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
                [
                    'title' => 'Die-cut & Shape-based Gimmicks',
                    'description' => 'Unique designs tailored to your brand or campaign.',
                    'image_path' => 'uploads/solutions/items/diecut-shape-gimmicks.png',
                    'sort_order' => 4,
                    'is_active' => true,
                ],
                [
                    'title' => 'Interactive Print Solutions',
                    'description' => 'Puzzle formats, magic gimmicks, mirror inputs and more.',
                    'image_path' => 'uploads/solutions/items/interactive-print-solutions.png',
                    'sort_order' => 5,
                    'is_active' => true,
                ],
                [
                    'title' => 'Product Launch Gimmicks',
                    'description' => 'Innovative launch boxes and customised promotional concepts.',
                    'image_path' => 'uploads/solutions/items/product-launch-gimmicks.png',
                    'sort_order' => 6,
                    'is_active' => true,
                ],
                [
                    'title' => 'Medical & Educational Inputs',
                    'description' => 'Dosage wheels, visual detailers and informative promotional tools.',
                    'image_path' => 'uploads/solutions/items/medical-educational-inputs.png',
                    'sort_order' => 7,
                    'is_active' => true,
                ],
            ]);
        }

        if ($gimmicks && $gimmicks->media()->count() === 0) {
            $gimmicks->media()->createMany([
                ['title' => '3D Gimmick', 'media_type' => 'video', 'media_path' => 'uploads/solutions/media/3d gimmick.mp4', 'sort_order' => 1, 'is_active' => true],
                ['title' => 'Car Pull Out Gimmick', 'media_type' => 'video', 'media_path' => 'uploads/solutions/media/Car pull out.mp4', 'sort_order' => 2, 'is_active' => true],
                ['title' => 'Die Cut Label Gimmick', 'media_type' => 'video', 'media_path' => 'uploads/solutions/media/Die cut lbl.mp4', 'sort_order' => 3, 'is_active' => true],
                ['title' => 'Feedback Gimmick', 'media_type' => 'video', 'media_path' => 'uploads/solutions/media/feedback gimmick galact.mp4', 'sort_order' => 4, 'is_active' => true],
                ['title' => 'Launch Box', 'media_type' => 'video', 'media_path' => 'uploads/solutions/media/Launch Box.mp4', 'sort_order' => 5, 'is_active' => true],
                ['title' => 'Magic Gimmick', 'media_type' => 'video', 'media_path' => 'uploads/solutions/media/magic gimmick.mp4', 'sort_order' => 6, 'is_active' => true],
                ['title' => 'Magnet Gimmick', 'media_type' => 'video', 'media_path' => 'uploads/solutions/media/Magnet gimmick.mp4', 'sort_order' => 7, 'is_active' => true],
                ['title' => 'Sound & Light Gimmick', 'media_type' => 'video', 'media_path' => 'uploads/solutions/media/Sound & Light Gimmick.mp4', 'sort_order' => 8, 'is_active' => true],
            ]);
        }

        // Corporate Gifting Cards
        $corporate = Solution::where('slug', 'corporate-gifting')->first();
        if ($corporate && $corporate->items()->count() === 0) {
            $corporate->items()->createMany([
                ['title' => 'Branded Gifts', 'description' => 'Customised merchandise and utility products featuring your brand identity.', 'image_path' => 'uploads/solutions/items/cg-branded-gifts.png', 'sort_order' => 1, 'is_active' => true],
                ['title' => 'Festival Hampers', 'description' => 'Thoughtfully curated hampers for festive celebrations and corporate occasions.', 'image_path' => 'uploads/solutions/items/cg-festival-hampers.png', 'sort_order' => 2, 'is_active' => true],
                ['title' => 'Employee Welcome Kits', 'description' => 'Personalised onboarding kits that make employees feel valued from day one.', 'image_path' => 'uploads/solutions/items/cg-welcome-kits.png', 'sort_order' => 3, 'is_active' => true],
                ['title' => 'Medical Educational Inputs', 'description' => 'Customised educational and promotional materials designed for healthcare professionals.', 'image_path' => 'uploads/solutions/items/medical-educational-inputs.png', 'sort_order' => 4, 'is_active' => true],
                ['title' => 'Customised Concept Inputs', 'description' => 'Creative, tailor-made gifting concepts developed around your brand, campaign or occasion.', 'image_path' => 'uploads/solutions/items/cg-custom-concepts.png', 'sort_order' => 5, 'is_active' => true],
            ]);
        }

        // Events & Exhibitions Cards + Event Gallery
        $events = Solution::where('slug', 'events-exhibitions')->first();
        if ($events && $events->items()->count() === 0) {
            $events->items()->createMany([
                ['title' => 'Stall Designing', 'description' => 'Creative, customised stall concepts that bring your brand identity to life.', 'image_path' => 'uploads/solutions/items/ev-stall-designing.png', 'sort_order' => 1, 'is_active' => true],
                ['title' => 'Stall Fabrication', 'description' => 'End-to-end fabrication and on-site execution of exhibition stalls.', 'image_path' => 'uploads/solutions/items/ev-stall-fabrication.png', 'sort_order' => 2, 'is_active' => true],
                ['title' => 'Live Conference Gifting', 'description' => 'Personalised gifting experiences that engage delegates and create memorable moments.', 'image_path' => 'uploads/solutions/items/ev-conference-gifting.png', 'sort_order' => 3, 'is_active' => true],
                ['title' => 'Product Launch Events', 'description' => 'Well-planned launch experiences to showcase products and build brand excitement.', 'image_path' => 'uploads/solutions/items/ev-product-launch.png', 'sort_order' => 4, 'is_active' => true],
                ['title' => 'Annual Meetings', 'description' => 'Seamless event planning and execution for corporate annual meets and business gatherings.', 'image_path' => 'uploads/solutions/items/ev-annual-meetings.png', 'sort_order' => 5, 'is_active' => true],
                ['title' => 'Continuing Medical Education (CME)', 'description' => 'Organising professional medical education programmes and engaging experiences for healthcare professionals.', 'image_path' => 'uploads/solutions/items/ev-cme.png', 'sort_order' => 6, 'is_active' => true],
            ]);
        }

        if ($events && $events->media()->count() === 0) {
            $galleryFiles = [
                ['Stall Designing 1', '1.png'], ['Stall Designing 2', '1.1.png'], ['Stall Designing 3', '1.2.png'], ['Stall Designing 4', '1.3.png'],
                ['Stall Fabrication 1', '2.png'], ['Stall Fabrication 2', '2.1.png'], ['Stall Fabrication 3', '2.2.png'], ['Stall Fabrication 4', '2.3.png'],
                ['Live Conference Gifting 1', '3.png'], ['Live Conference Gifting 2', '3.1.png'], ['Live Conference Gifting 3', '3.2.png'], ['Live Conference Gifting 4', '3.3.png'],
                ['Product Launch Events 1', '4.png'], ['Product Launch Events 2', '4.1.png'], ['Product Launch Events 3', '4.2.png'], ['Product Launch Events 4', '4.3.png'],
                ['CME 1', '5.png'], ['CME 2', '5.1.png'], ['CME 3', '5.2.png'],
            ];
            $mediaRows = [];
            foreach ($galleryFiles as $i => [$label, $file]) {
                $mediaRows[] = [
                    'title' => $label,
                    'media_type' => 'image',
                    'media_path' => 'uploads/solutions/media/events/' . $file,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ];
            }
            $events->media()->createMany($mediaRows);
        }

        // Branding & Marketing Cards
        $branding = Solution::where('slug', 'branding-marketing')->first();
        if ($branding && $branding->items()->count() === 0) {
            $branding->items()->createMany([
                ['title' => 'Brand Identity Kits', 'description' => 'Thoughtful brand essentials that keep your visual identity consistent and visible.', 'image_path' => 'uploads/solutions/items/bm-identity-kits.png', 'sort_order' => 1, 'is_active' => true],
                ['title' => 'Campaign Collateral', 'description' => 'Custom campaign materials that turn a strong idea into a clear brand story.', 'image_path' => 'uploads/solutions/items/bm-campaign-collateral.png', 'sort_order' => 2, 'is_active' => true],
                ['title' => 'Digital Brand Assets', 'description' => 'Useful visual assets that help your message travel further and faster.', 'image_path' => 'uploads/solutions/items/bm-digital-assets.png', 'sort_order' => 3, 'is_active' => true],
                ['title' => 'Packaging & Print', 'description' => 'Branded packaging and print details designed to make every handover count.', 'image_path' => 'uploads/solutions/items/bm-packaging-print.png', 'sort_order' => 4, 'is_active' => true],
                ['title' => 'Promotional Branding', 'description' => 'High-utility merchandise that keeps your brand present in everyday life.', 'image_path' => 'uploads/solutions/items/bm-promotional-branding.png', 'sort_order' => 5, 'is_active' => true],
                ['title' => 'Custom Brand Experiences', 'description' => 'End-to-end ideas that connect products, people and brand purpose.', 'image_path' => 'uploads/solutions/items/bm-custom-experiences.png', 'sort_order' => 6, 'is_active' => true],
            ]);
        }
    }
}
