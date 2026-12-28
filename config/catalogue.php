<?php
/**
 * OFFICIAL SOFTWARE CATALOGUE & PRICING — SINGLE SOURCE OF TRUTH
 * Strictly limited to the 4 approved WELDO products and verified annual INR pricing.
 * Used as fallback when DB is not yet provisioned and as reference for CMS seeding.
 */

return [
    'commercial_terms' => [
        [
            'key' => 'cloud',
            'title' => '100% Cloud-Based System',
            'detail' => 'Delivered through a reliable annual cloud software subscription model.',
        ],
        [
            'key' => 'timeline',
            'title' => 'Approx. 2-Day Installation',
            'detail' => 'Installation time is approximately two days, subject to confirmation and project requirements.',
        ],
        [
            'key' => 'no_fee',
            'title' => 'No Installation Charges',
            'detail' => 'Zero separate installation charges on all four official software products.',
        ],
        [
            'key' => 'payment',
            'title' => 'Flexible 50 / 50 Payment Plan',
            'detail' => '50% payment before installation and 50% after installation.',
        ],
    ],
    'promotion' => [
        'is_active' => true,
        'badge' => '10% Instant Discount',
        'title' => '10% Instant Discount on Selected Products',
        'description' => 'Available on selected WELDO cloud software products only. Not applied automatically to every product or plan.',
        'applicable_slugs' => ['billing-account-crm', 'business-crm'], // Editable in Admin CMS
        'valid_note' => 'Editable in Admin CMS — confirm eligibility during demo or enquiry.',
    ],
    'products' => [
        [
            'id' => 1,
            'slug' => 'billing-account-crm',
            'name' => 'Billing & Account CRM',
            'tagline' => 'Manage Billing, Customers & Accounts Easily.',
            'category' => 'Billing & Accounts',
            'accent' => '#1D4ED8',
            'badge_bg' => '#EFF6FF',
            'summary' => 'A cloud-based billing and account management solution designed to help businesses organize billing, customer accounts, and financial records in one dependable workspace.',
            'plans' => [
                [
                    'tier' => 'starter',
                    'name' => 'Starter',
                    'price' => 5000,
                    'intended_for' => 'Small businesses getting started with structured cloud billing and customer accounts.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                ],
                [
                    'tier' => 'professional',
                    'name' => 'Professional',
                    'price' => 9000,
                    'intended_for' => 'Growing businesses managing higher billing volume and multi-member account coordination.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                    'highlighted' => true,
                ],
                [
                    'tier' => 'enterprise',
                    'name' => 'Enterprise',
                    'price' => 15000,
                    'intended_for' => 'Established organizations requiring broader operational scale and tailored onboarding.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                ],
            ],
        ],
        [
            'id' => 2,
            'slug' => 'business-crm',
            'name' => 'Business CRM',
            'tagline' => 'Build Stronger Customer Relationships.',
            'category' => 'Customer Relationships',
            'accent' => '#0284C7',
            'badge_bg' => '#F0F9FF',
            'summary' => 'A cloud-based business CRM focused on customer relationship management and team coordination so every customer interaction builds long-term trust.',
            'plans' => [
                [
                    'tier' => 'starter',
                    'name' => 'Starter',
                    'price' => 6000,
                    'intended_for' => 'Small teams organizing customer records and daily follow-ups in the cloud.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                ],
                [
                    'tier' => 'professional',
                    'name' => 'Professional',
                    'price' => 10000,
                    'intended_for' => 'Growing sales and relationship teams coordinating active pipelines and accounts.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                    'highlighted' => true,
                ],
                [
                    'tier' => 'enterprise',
                    'name' => 'Enterprise',
                    'price' => 17000,
                    'intended_for' => 'Multi-team organizations scaling customer relationship workflows company-wide.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                ],
            ],
        ],
        [
            'id' => 3,
            'slug' => 'inventory-manufacturing-erp',
            'name' => 'Inventory & Manufacturing ERP',
            'tagline' => 'Track, Manage & Grow Your Inventory.',
            'category' => 'Inventory & Manufacturing',
            'accent' => '#0F766E',
            'badge_bg' => '#F0FDFA',
            'summary' => 'A cloud-based inventory and manufacturing ERP built to bring clarity, control, and structure to stock tracking and manufacturing-related operations.',
            'plans' => [
                [
                    'tier' => 'starter',
                    'name' => 'Starter',
                    'price' => 10000,
                    'intended_for' => 'Small units and businesses transitioning from manual registers to cloud inventory control.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                ],
                [
                    'tier' => 'professional',
                    'name' => 'Professional',
                    'price' => 18000,
                    'intended_for' => 'Growing manufacturing and distribution operations managing active stock and production.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                    'highlighted' => true,
                ],
                [
                    'tier' => 'enterprise',
                    'name' => 'Enterprise',
                    'price' => 30000,
                    'intended_for' => 'Larger manufacturing enterprises needing high-volume coordination and custom configuration.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                ],
            ],
        ],
        [
            'id' => 4,
            'slug' => 'hrms-workforce-management',
            'name' => 'HRMS & Workforce Management',
            'tagline' => 'Manage Your People, Build Productivity.',
            'category' => 'HR & Workforce',
            'accent' => '#4F46E5',
            'badge_bg' => '#EEF2FF',
            'summary' => 'A cloud-based workforce and human resource management solution designed to organize people operations and support everyday team productivity.',
            'plans' => [
                [
                    'tier' => 'starter',
                    'name' => 'Starter',
                    'price' => 5000,
                    'intended_for' => 'Small teams moving employee management from spreadsheets into a structured cloud system.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                ],
                [
                    'tier' => 'professional',
                    'name' => 'Professional',
                    'price' => 10000,
                    'intended_for' => 'Growing companies coordinating larger teams and structured HR administration.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                    'highlighted' => true,
                ],
                [
                    'tier' => 'enterprise',
                    'name' => 'Enterprise',
                    'price' => 17000,
                    'intended_for' => 'Established organizations managing multi-department workforce operations at scale.',
                    'user_limit' => 'To be confirmed (CMS editable)',
                ],
            ],
        ],
    ],
];
