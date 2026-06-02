<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\HomepageSection;
use App\Models\ProjectCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Reset cached roles/permissions ──────────────────────────────
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─── Permissions ─────────────────────────────────────────────────
        $permissions = [
            // Users
            'view users', 'create users', 'edit users', 'delete users',
            // Projects
            'view projects', 'create projects', 'edit projects', 'delete projects',
            // Categories
            'view categories', 'create categories', 'edit categories', 'delete categories',
            // Services
            'view services', 'create services', 'edit services', 'delete services',
            // Certifications
            'view certifications', 'create certifications', 'edit certifications', 'delete certifications',
            // Messages
            'view messages', 'update messages',
            // Settings
            'view settings', 'edit settings',
            // Homepage
            'view homepage', 'edit homepage',
            // SEO
            'view seo', 'edit seo',
            // Media
            'view media', 'upload media', 'delete media',
            // Activity Logs
            'view activity logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ─── Roles ───────────────────────────────────────────────────────
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $admin      = Role::firstOrCreate(['name' => 'admin']);
        $editor     = Role::firstOrCreate(['name' => 'editor']);

        // Super Admin gets all permissions
        $superAdmin->syncPermissions(Permission::all());

        // Admin: all except user management
        $admin->syncPermissions(
            Permission::whereNotIn('name', ['view users', 'create users', 'edit users', 'delete users'])->get()
        );

        // Editor: create/edit content, no user/settings/seo management
        $editor->syncPermissions([
            'view projects', 'create projects', 'edit projects',
            'view categories', 'create categories', 'edit categories',
            'view services', 'create services', 'edit services',
            'view certifications', 'create certifications', 'edit certifications',
            'view messages',
            'view media', 'upload media',
        ]);

        // ─── Super Admin User ─────────────────────────────────────────────
        $superAdminUser = User::firstOrCreate(
            ['email' => 'superadmin@novavolt.com'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('NovaVolt@2024!'),
            ]
        );
        $superAdminUser->assignRole('super-admin');

        // ─── Default Settings ─────────────────────────────────────────────
        $defaultSettings = [
            ['key' => 'company_name',      'value' => 'NovaVolt',                    'type' => 'text',     'group' => 'general',  'label' => 'Company Name'],
            ['key' => 'company_tagline',   'value' => 'Engineering Power Solutions', 'type' => 'text',     'group' => 'general',  'label' => 'Company Tagline'],
            ['key' => 'address',           'value' => '',                             'type' => 'textarea', 'group' => 'contact',  'label' => 'Office Address'],
            ['key' => 'phone_primary',     'value' => '',                             'type' => 'phone',    'group' => 'contact',  'label' => 'Primary Phone'],
            ['key' => 'phone_secondary',   'value' => '',                             'type' => 'phone',    'group' => 'contact',  'label' => 'Secondary Phone'],
            ['key' => 'email_primary',     'value' => '',                             'type' => 'email',    'group' => 'contact',  'label' => 'Primary Email'],
            ['key' => 'email_secondary',   'value' => '',                             'type' => 'email',    'group' => 'contact',  'label' => 'Secondary Email'],
            ['key' => 'google_maps_url',   'value' => '',                             'type' => 'url',      'group' => 'contact',  'label' => 'Google Maps URL'],
            ['key' => 'whatsapp_number',   'value' => '',                             'type' => 'phone',    'group' => 'contact',  'label' => 'WhatsApp Number'],
            ['key' => 'linkedin_url',      'value' => '',                             'type' => 'url',      'group' => 'social',   'label' => 'LinkedIn URL'],
            ['key' => 'facebook_url',      'value' => '',                             'type' => 'url',      'group' => 'social',   'label' => 'Facebook URL'],
            ['key' => 'instagram_url',     'value' => '',                             'type' => 'url',      'group' => 'social',   'label' => 'Instagram URL'],
            ['key' => 'seo_default_title', 'value' => 'NovaVolt | Engineering Power Solutions', 'type' => 'text', 'group' => 'seo', 'label' => 'Default SEO Title'],
            ['key' => 'seo_description',   'value' => 'NovaVolt delivers professional electrical engineering and power solutions.', 'type' => 'textarea', 'group' => 'seo', 'label' => 'Default Meta Description'],
        ];

        foreach ($defaultSettings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }

        // ─── Homepage Sections ────────────────────────────────────────────
        $sections = [
            [
                'section_key' => 'hero',
                'title'       => 'Engineering Power Solutions',
                'subtitle'    => 'Delivering reliable electrical infrastructure for industrial, commercial, and utility-scale projects.',
                'is_active'   => true,
                'sort_order'  => 1,
                'meta'        => [
                    'cta_primary_label' => 'View Our Projects',
                    'cta_primary_url'   => '/projects',
                    'cta_secondary_label' => 'Get in Touch',
                    'cta_secondary_url'   => '/contact',
                ],
            ],
            [
                'section_key' => 'stats',
                'title'       => 'Proven at Scale',
                'is_active'   => true,
                'sort_order'  => 2,
                'meta'        => [
                    'stats' => [
                        ['value' => '200+', 'label' => 'Projects Completed'],
                        ['value' => '15+',  'label' => 'Years of Experience'],
                        ['value' => '50+',  'label' => 'Expert Engineers'],
                        ['value' => '30+',  'label' => 'Certifications'],
                    ],
                ],
            ],
            [
                'section_key' => 'cta',
                'title'       => 'Ready to Power Your Next Project?',
                'subtitle'    => 'Talk to our engineering team today.',
                'is_active'   => true,
                'sort_order'  => 3,
                'meta'        => [
                    'cta_label' => 'Contact Us',
                    'cta_url'   => '/contact',
                ],
            ],
        ];

        foreach ($sections as $section) {
            HomepageSection::firstOrCreate(['section_key' => $section['section_key']], $section);
        }

        // ─── Default Project Categories ───────────────────────────────────
        $categories = [
            ['name' => 'Power Distribution',         'slug' => 'power-distribution'],
            ['name' => 'Electrical Infrastructure',   'slug' => 'electrical-infrastructure'],
            ['name' => 'Substations',                 'slug' => 'substations'],
            ['name' => 'Solar Energy',                'slug' => 'solar-energy'],
            ['name' => 'Industrial Installations',    'slug' => 'industrial-installations'],
            ['name' => 'Maintenance',                 'slug' => 'maintenance'],
            ['name' => 'Testing & Commissioning',     'slug' => 'testing-commissioning'],
        ];

        foreach ($categories as $i => $cat) {
            ProjectCategory::firstOrCreate(['slug' => $cat['slug']], array_merge($cat, ['sort_order' => $i + 1]));
        }

        $this->command->info('');
        $this->command->info('✅ NovaVolt seeded successfully!');
        $this->command->info('');
        $this->command->info('─────────────────────────────────────────');
        $this->command->info('  Super Admin credentials:');
        $this->command->info('  Email:    superadmin@novavolt.com');
        $this->command->info('  Password: NovaVolt@2024!');
        $this->command->info('  ⚠️  Change this password immediately in production!');
        $this->command->info('─────────────────────────────────────────');
        $this->command->info('');
    }
}
