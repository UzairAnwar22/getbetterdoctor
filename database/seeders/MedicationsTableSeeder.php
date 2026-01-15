<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Treatment;
use App\Models\Medication;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicationsTableSeeder extends Seeder
{
    public function run()
    {
        // Truncate medication releted tables
        // DB::table('supply_options')->truncate();
        // DB::table('usage_frequencies')->truncate();
        // DB::table('doses')->truncate();
        // DB::table('medications')->truncate();
        // DB::table('treatments')->truncate();

        // Seed treatments table
        DB::table('treatments')->insert([
            ['id' => 1, 'name' => 'Skin Care', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['id' => 2, 'name' => 'Hair Loss', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['id' => 3, 'name' => 'Women\'s Sexual Health', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['id' => 4, 'name' => 'Erectile Dysfunction', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]
        ]);

        // Seed medications table
        $medications = [
            [
                'id' => 1,
                'treatment_id' => 1,
                'name' => 'Tretinoin Cream',
                'short_desc' => 'Treatment for Skin Care',
                'description' => 'Tretinoin is used to treat acne and other skin conditions.',
                'generic_name' => 'Tretinoin',
                'generic_desc' => '',
                'generic_form' => 'Cream',
                'image' => 'images/web/medicines/skin-care-tretinoin.png',
                'md_ques_id' => 'a1719199-6b16-4e5c-b9b6-3503f0b09da4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 2,
                'treatment_id' => 2,
                'name' => 'Finasteride Tablets',
                'short_desc' => 'Treatment for Hair Loss',
                'description' => 'Finasteride is used to treat hair loss in men.',
                'generic_name' => 'Finasteride',
                'generic_desc' => '',
                'generic_form' => 'Tablets',
                'image' => 'images/web/medicines/hair-loss-finasteride-tablets.png',
                'md_ques_id' => 'a1719199-6b16-4e5c-b9b6-3503f0b09da4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 3,
                'treatment_id' => 2,
                'name' => 'Hair Loss Droplets',
                'short_desc' => 'Treatment for Hair Loss',
                'description' => 'Hair Loss Droplets are used to treat hair loss in men.',
                'generic_name' => '3-1 Hair Treatment',
                'generic_desc' => '',
                'generic_form' => 'Droplets',
                'image' => 'images/web/medicines/hair-loss-droplets.png',
                'md_ques_id' => 'a1719199-6b16-4e5c-b9b6-3503f0b09da4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 4,
                'treatment_id' => 3,
                'name' => 'Scream Cream',
                'short_desc' => 'Treatment for Women\'s Sexual Health',
                'description' => 'Scream Cream is used to enhance sexual pleasure in women.',
                'generic_name' => 'Scream Cream',
                'generic_desc' => '',
                'generic_form' => 'Cream',
                'image' => 'images/web/medicines/womens-sexual-health-scream-cream.png',
                'md_ques_id' => 'a1719199-6b16-4e5c-b9b6-3503f0b09da4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 5,
                'treatment_id' => 4,
                'name' => 'Sildenafil As Needed Tablets',
                'short_desc' => 'Active ingredient in Viagra',
                'description' => 'Sildenafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED).',
                'generic_name' => 'Sildenafil',
                'generic_desc' => '',
                'generic_form' => 'Tablets',
                'image' => 'images/web/medicines/ed-sildenafil-as-needed-tablets.png',
                'md_ques_id' => 'a1719199-6b16-4e5c-b9b6-3503f0b09da4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 6,
                'treatment_id' => 4,
                'name' => 'Tadalafil As Needed Tablets',
                'short_desc' => 'Active ingredient in Cialis',
                'description' => 'Tadalafil is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED).',
                'generic_name' => 'Tadalafil',
                'generic_desc' => '',
                'generic_form' => 'Tablets',
                'image' => 'images/web/medicines/ed-tadalafil-as-needed-tablets.png',
                'md_ques_id' => 'a1719199-6b16-4e5c-b9b6-3503f0b09da4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 7,
                'treatment_id' => 4,
                'name' => 'Sildenafil Troche',
                'short_desc' => 'Active ingredient in Viagra',
                'description' => 'Sildenafil Troche is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED).',
                'generic_name' => 'Sildenafil Troche',
                'generic_desc' => '',
                'generic_form' => 'Troche',
                'image' => 'images/web/medicines/ed-sildenafil-troche.png',
                'md_ques_id' => 'a1719199-6b16-4e5c-b9b6-3503f0b09da4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 8,
                'treatment_id' => 4,
                'name' => 'Tadalafil Troche',
                'short_desc' => 'Active ingredient in Cialis',
                'description' => 'Tadalafil Troche is a PDE5 Inhibitor that is FDA-approved for the treatment of erectile dysfunction (ED).',
                'generic_name' => 'Tadalafil Troche',
                'generic_desc' => '',
                'generic_form' => 'Troche',
                'image' => 'images/web/medicines/ed-tadalafil-troche.png',
                'md_ques_id' => 'a1719199-6b16-4e5c-b9b6-3503f0b09da4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'id' => 9,
                'treatment_id' => 4,
                'name' => 'Tadalafil Daily Tablets',
                'short_desc' => 'Active ingredient in Cialis',
                'description' => 'Tadalafil Daily Tablets are used for daily treatment of erectile dysfunction (ED).',
                'generic_name' => 'Tadalafil Daily Tablets',
                'generic_desc' => '',
                'generic_form' => 'Tablets',
                'image' => 'images/web/medicines/ed-tadalafil-daily-tablets.png',
                'md_ques_id' => 'a1719199-6b16-4e5c-b9b6-3503f0b09da4',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('medications')->insert($medications);

        $doses = [];
        $usage_frequencies = [];
        $supply_options = [];

        $doses[] = [
            'id' => 1,
            'medication_id' => 1,
            'dose_title' => '20 GM',
            'price_per_dose' => 78.00,
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 1,
            'dose_id' => 1,
            'frequency_times' => 1,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 1,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 1,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $doses[] = [
            'id' => 2,
            'medication_id' => 2,
            'dose_title' => '1 MG',
            'price_per_dose' => 60.00,
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 2,
            'dose_id' => 2,
            'frequency_times' => 28,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 2,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $doses[] = [
            'id' => 3,
            'medication_id' => 3,
            'dose_title' => '15 ML',
            'price_per_dose' => 45.00,
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 3,
            'dose_id' => 3,
            'frequency_times' => 1,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 3,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $doses[] = [
            'id' => 4,
            'medication_id' => 4,
            'dose_title' => '15 GM',
            'price_per_dose' => 58.00,
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 4,
            'dose_id' => 4,
            'frequency_times' => 1,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 4,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 4,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];


        $doses[] = [
            'id' => 5,
            'medication_id' => 5,
            'dose_title' => '25 MG',
            'price_per_dose' => 4.00,
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 5,
            'dose_id' => 5,
            'frequency_times' => 6,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 6,
            'dose_id' => 5,
            'frequency_times' => 8,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 7,
            'dose_id' => 5,
            'frequency_times' => 10,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 8,
            'dose_id' => 5,
            'frequency_times' => 12,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 9,
            'dose_id' => 5,
            'frequency_times' => 14,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 5,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 5,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 6,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 6,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 7,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 7,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 8,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 8,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 9,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 9,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $doses[] = [
            'id' => 6,
            'medication_id' => 5,
            'dose_title' => '50 MG',
            'price_per_dose' => 6.00,
            'is_most_popular' => true,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 10,
            'dose_id' => 6,
            'frequency_times' => 6,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 11,
            'dose_id' => 6,
            'frequency_times' => 8,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 12,
            'dose_id' => 6,
            'frequency_times' => 10,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 13,
            'dose_id' => 6,
            'frequency_times' => 12,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 14,
            'dose_id' => 6,
            'frequency_times' => 14,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 10,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 10,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 11,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 11,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 12,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 12,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 13,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 13,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 14,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 14,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $doses[] = [
            'id' => 7,
            'medication_id' => 5,
            'dose_title' => '100 MG',
            'price_per_dose' => 8.00,
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 15,
            'dose_id' => 7,
            'frequency_times' => 6,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 16,
            'dose_id' => 7,
            'frequency_times' => 8,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 17,
            'dose_id' => 7,
            'frequency_times' => 10,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 18,
            'dose_id' => 7,
            'frequency_times' => 12,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 19,
            'dose_id' => 7,
            'frequency_times' => 14,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 15,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 15,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 16,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 16,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 17,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 17,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 18,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 18,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 19,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 19,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $doses[] = [
            'id' => 8,
            'medication_id' => 6,
            'dose_title' => '10 MG',
            'price_per_dose' => 6.00,
            'is_most_popular' => true,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 20,
            'dose_id' => 8,
            'frequency_times' => 6,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 21,
            'dose_id' => 8,
            'frequency_times' => 8,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 22,
            'dose_id' => 8,
            'frequency_times' => 10,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 23,
            'dose_id' => 8,
            'frequency_times' => 12,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 24,
            'dose_id' => 8,
            'frequency_times' => 14,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 20,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 20,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 21,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 21,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 22,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 22,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 23,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 23,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 24,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 24,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $doses[] = [
            'id' => 9,
            'medication_id' => 6,
            'dose_title' => '20 MG',
            'price_per_dose' => 8.00,
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 25,
            'dose_id' => 9,
            'frequency_times' => 6,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 26,
            'dose_id' => 9,
            'frequency_times' => 8,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 27,
            'dose_id' => 9,
            'frequency_times' => 10,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 28,
            'dose_id' => 9,
            'frequency_times' => 12,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 29,
            'dose_id' => 9,
            'frequency_times' => 14,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 25,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 25,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 26,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 26,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 27,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 27,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 28,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 28,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 29,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 29,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];


        $doses[] = [
            'id' => 10,
            'medication_id' => 7,
            'dose_title' => '40 MG',
            'price_per_dose' => 6.00,
            'is_most_popular' => true,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 30,
            'dose_id' => 10,
            'frequency_times' => 6,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 31,
            'dose_id' => 10,
            'frequency_times' => 12,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 32,
            'dose_id' => 10,
            'frequency_times' => 18,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 30,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 30,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 31,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 31,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 32,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 32,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];


        $doses[] = [
            'id' => 11,
            'medication_id' => 7,
            'dose_title' => '80 MG',
            'price_per_dose' => 8.00,
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 33,
            'dose_id' => 11,
            'frequency_times' => 6,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 34,
            'dose_id' => 11,
            'frequency_times' => 12,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 33,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 33,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 34,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 34,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];


        $doses[] = [
            'id' => 12,
            'medication_id' => 8,
            'dose_title' => '12 MG',
            'price_per_dose' => 6.00,
            'is_most_popular' => true,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 35,
            'dose_id' => 12,
            'frequency_times' => 6,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 36,
            'dose_id' => 12,
            'frequency_times' => 12,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 37,
            'dose_id' => 12,
            'frequency_times' => 18,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 35,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 35,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 36,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 36,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 37,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 37,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];


        $doses[] = [
            'id' => 13,
            'medication_id' => 8,
            'dose_title' => '17 MG',
            'price_per_dose' => 8.00,
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 38,
            'dose_id' => 13,
            'frequency_times' => 6,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 39,
            'dose_id' => 13,
            'frequency_times' => 12,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 38,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 38,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 39,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 39,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];


        $doses[] = [
            'id' => 14,
            'medication_id' => 9,
            'dose_title' => '2.5 MG',
            'price_per_dose' => 3.00,
            'is_most_popular' => true,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 40,
            'dose_id' => 14,
            'frequency_times' => 28,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 40,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 40,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $doses[] = [
            'id' => 15,
            'medication_id' => 9,
            'dose_title' => '5 MG',
            'price_per_dose' => 3.00,
            'is_most_popular' => false,
            'is_default' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $usage_frequencies[] = [
            'id' => 41,
            'dose_id' => 15,
            'frequency_times' => 28,
            'frequency' => 'month',
            'is_most_popular' => false,
            'is_default' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 41,
            'no_of_months' => 1,
            'shipping_frequency' => 'monthly',
            'is_most_popular' => false,
            'is_default' => true,
            'doctor_visit_waived' => false,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];

        $supply_options[] = [
            'usage_frequency_id' => 41,
            'no_of_months' => 3,
            'shipping_frequency' => 'quarterly',
            'is_most_popular' => false,
            'is_default' => false,
            'doctor_visit_waived' => true,
            'doctor_visit_charges' => 30.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ];


        DB::table('doses')->insert($doses);
        DB::table('usage_frequencies')->insert($usage_frequencies);
        DB::table('supply_options')->insert($supply_options);


        $treatments = Treatment::all();
        foreach($treatments as $tratment){
            $tratment->slug = Str::slug($tratment->name);
            $tratment->save();
        }

        $medications = Medication::all();
        foreach($medications as $medication){
            $medication->slug = Str::slug($medication->name);
            $medication->save();
        }

    }
}
