<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Redberry\PageBuilderPlugin\Models\PageBuilderBlock;

class PageBuilderBlockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a sample page with predefined blocks
        $samplePage = Page::create([
            'title' => 'Sample Page with Blocks',
            'slug' => 'sample-page',
            'content' => 'Sample page with predata blocks',
            'status' => 'draft',
        ]);

        // Sample block with predefined data
        PageBuilderBlock::create([
            'block_type' => 'sample',
            'order' => 1,
            'page_builder_blockable_id' => $samplePage->id,
            'page_builder_blockable_type' => Page::class,
            'data' => json_encode([
                'image' => null,
                'text' => '<h1>Welcome to Our Page</h1><p>This is a sample block with predata that you can use as a starting point for your pages.</p>',
            ]),
        ]);

        // Create another page with different block configuration
        $aboutPage = Page::create([
            'title' => 'About Us',
            'slug' => 'about-us',
            'content' => 'About us page with predata blocks',
            'status' => 'published',
        ]);

        PageBuilderBlock::create([
            'block_type' => 'sample',
            'order' => 1,
            'page_builder_blockable_id' => $aboutPage->id,
            'page_builder_blockable_type' => Page::class,
            'data' => json_encode([
                'image' => null,
                'text' => '<h1>About Us</h1><p>Learn more about our company and what we do.</p>',
            ]),
        ]);

        PageBuilderBlock::create([
            'block_type' => 'sample',
            'order' => 2,
            'page_builder_blockable_id' => $aboutPage->id,
            'page_builder_blockable_type' => Page::class,
            'data' => json_encode([
                'image' => null,
                'text' => '<h2>Our Mission</h2><p>To provide excellent service and products to our customers.</p>',
            ]),
        ]);

        // Create a homepage template
        $homepage = Page::create([
            'title' => 'Home',
            'slug' => 'home',
            'content' => 'Home page with predata blocks',
            'status' => 'published',
        ]);

        PageBuilderBlock::create([
            'block_type' => 'sample',
            'order' => 1,
            'page_builder_blockable_id' => $homepage->id,
            'page_builder_blockable_type' => Page::class,
            'data' => json_encode([
                'image' => null,
                'text' => '<h1>Welcome to Our Website</h1><p>Discover amazing content and services tailored just for you.</p>',
            ]),
        ]);

        PageBuilderBlock::create([
            'block_type' => 'sample',
            'order' => 2,
            'page_builder_blockable_id' => $homepage->id,
            'page_builder_blockable_type' => Page::class,
            'data' => json_encode([
                'image' => null,
                'text' => '<h2>Featured Products</h2><p>Check out our latest offerings and special deals.</p>',
            ]),
        ]);

        PageBuilderBlock::create([
            'block_type' => 'sample',
            'order' => 3,
            'page_builder_blockable_id' => $homepage->id,
            'page_builder_blockable_type' => Page::class,
            'data' => json_encode([
                'image' => null,
                'text' => '<h2>Why Choose Us</h2><p>Quality products, exceptional service, and unbeatable prices.</p>',
            ]),
        ]);

        $this->command->info('Page builder blocks seeded successfully!');
        $this->command->info('Created sample pages:');
        $this->command->info('  - Sample Page with Blocks (slug: sample-page)');
        $this->command->info('  - About Us (slug: about-us)');
        $this->command->info('  - Home (slug: home)');
    }
}
