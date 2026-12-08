<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Active Country & Seeder Country
    |--------------------------------------------------------------------------
    | Supported presets: IN, US, GB, AE, AU, CA
    */
    'default' => strtoupper((string) env('APP_COUNTRY', 'IN')),
    'seed_country' => strtoupper((string) env('SEED_COUNTRY', env('APP_COUNTRY', 'IN'))),

    /*
    |--------------------------------------------------------------------------
    | Optional .env Overrides (leave empty to use the active country preset)
    |--------------------------------------------------------------------------
    */
    'overrides' => [
        'currency_code' => env('APP_CURRENCY_CODE'),
        'currency_symbol' => env('APP_CURRENCY_SYMBOL'),
        'currency_locale' => env('APP_CURRENCY_LOCALE'),
        'timezone' => env('APP_TIMEZONE'),
        'phone_code' => env('APP_PHONE_CODE'),
        'tax_label' => env('APP_TAX_LABEL'),
        'tax_rate' => env('APP_TAX_RATE'),
        'company_address' => env('APP_COMPANY_ADDRESS'),
        'company_city' => env('APP_COMPANY_CITY'),
        'company_state' => env('APP_COMPANY_STATE'),
        'company_postal_code' => env('APP_COMPANY_POSTAL_CODE'),
        'company_country_name' => env('APP_COMPANY_COUNTRY_NAME'),
        'company_tax_id' => env('APP_COMPANY_TAX_ID'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Country Presets
    |--------------------------------------------------------------------------
    */
    'presets' => [
        'IN' => [
            'code' => 'IN',
            'name' => 'India',
            'currency_code' => 'INR',
            'currency_symbol' => '₹',
            'currency_locale' => 'en_IN',
            'faker_locale' => 'en_IN',
            'timezone' => 'Asia/Kolkata',
            'phone_code' => '+91',
            'tax_label' => 'GST',
            'tax_id_label' => 'GSTIN',
            'tax_rate' => 18.0,
            'price_multiplier' => 1.0,
            'default_address' => [
                'street' => '402 Business Bay, MG Road',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'postal_code' => '560001',
                'country' => 'India',
                'phone' => '+91 80 4123 8900',
                'tax_id' => '29ABCDE1234F1Z5',
            ],
            'sample_locations' => [
                ['street' => '14 Indiranagar 100 Feet Road', 'city' => 'Bengaluru', 'state' => 'Karnataka', 'postal_code' => '560038'],
                ['street' => '210 Bandra Kurla Complex', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'postal_code' => '400051'],
                ['street' => '88 Connaught Place, Outer Circle', 'city' => 'New Delhi', 'state' => 'Delhi', 'postal_code' => '110001'],
                ['street' => '45 Anna Salai, Teynampet', 'city' => 'Chennai', 'state' => 'Tamil Nadu', 'postal_code' => '600018'],
                ['street' => '305 Banjara Hills, Road No. 12', 'city' => 'Hyderabad', 'state' => 'Telangana', 'postal_code' => '500034'],
                ['street' => '19 FC Road, Shivajinagar', 'city' => 'Pune', 'state' => 'Maharashtra', 'postal_code' => '411004'],
                ['street' => '62 SG Highway, Bodakdev', 'city' => 'Ahmedabad', 'state' => 'Gujarat', 'postal_code' => '380054'],
                ['street' => '7 Park Street, Mullick Bazar', 'city' => 'Kolkata', 'state' => 'West Bengal', 'postal_code' => '700016'],
            ],
            'sample_people' => [
                'Aarav Sharma', 'Priya Nair', 'Rohan Kulkarni', 'Ananya Iyer',
                'Vikram Mehta', 'Sneha Patel', 'Karthik Reddy', 'Divya Deshmukh',
                'Siddharth Verma', 'Meera Krishnan', 'Arjun Malhotra', 'Kavita Joshi',
            ],
            'sample_companies' => [
                'Apex Precision Systems Pvt. Ltd.', 'Horizon Trade Corp', 'Meridian Solutions India',
                'Vertex Commerce Ventures', 'Crestline Enterprises', 'Pinnacle Services Group',
            ],
            'sample_phones' => [
                '+91 98450 11223', '+91 98201 33445', '+91 98111 55667', '+91 98400 77889',
                '+91 98480 99001', '+91 98220 22334', '+91 98250 44556', '+91 98300 66778',
            ],
            'sample_tax_ids' => [
                '29AABCA1234B1Z5', '27AADCH5678C1Z2', '07AAECM9012D1Z8', '33AAFCV3456E1Z1',
                '36AAGCP7890F1Z4', '24AAHCK2345G1Z7',
            ],
        ],

        'US' => [
            'code' => 'US',
            'name' => 'United States',
            'currency_code' => 'USD',
            'currency_symbol' => '$',
            'currency_locale' => 'en_US',
            'faker_locale' => 'en_US',
            'timezone' => 'America/New_York',
            'phone_code' => '+1',
            'tax_label' => 'Sales Tax',
            'tax_id_label' => 'EIN',
            'tax_rate' => 8.25,
            'price_multiplier' => 0.02,
            'default_address' => [
                'street' => '350 Fifth Avenue, Suite 1200',
                'city' => 'New York',
                'state' => 'NY',
                'postal_code' => '10118',
                'country' => 'United States',
                'phone' => '+1 (212) 555-0140',
                'tax_id' => '12-3456789',
            ],
            'sample_locations' => [
                ['street' => '420 Lexington Ave, Ste 400', 'city' => 'New York', 'state' => 'NY', 'postal_code' => '10170'],
                ['street' => '600 Congress Ave, Fl 14', 'city' => 'Austin', 'state' => 'TX', 'postal_code' => '78701'],
                ['street' => '125 S Clark St, Ste 900', 'city' => 'Chicago', 'state' => 'IL', 'postal_code' => '60603'],
                ['street' => '505 Montgomery St, Ste 700', 'city' => 'San Francisco', 'state' => 'CA', 'postal_code' => '94111'],
                ['street' => '1100 Peachtree St NE', 'city' => 'Atlanta', 'state' => 'GA', 'postal_code' => '30309'],
                ['street' => '800 Boylston St, Ste 1600', 'city' => 'Boston', 'state' => 'MA', 'postal_code' => '02199'],
                ['street' => '1201 Third Ave, Ste 1500', 'city' => 'Seattle', 'state' => 'WA', 'postal_code' => '98101'],
                ['street' => '1700 Lincoln St, Ste 2000', 'city' => 'Denver', 'state' => 'CO', 'postal_code' => '80203'],
            ],
            'sample_people' => [
                'Ethan Carter', 'Olivia Brooks', 'Liam Hayes', 'Sophia Bennett',
                'Noah Richardson', 'Ava Mitchell', 'Mason Foster', 'Isabella Reed',
                'Lucas Morgan', 'Mia Coleman', 'James Parker', 'Charlotte Price',
            ],
            'sample_companies' => [
                'Northstar Operations LLC', 'Summit Commercial Group', 'Meridian Partners Inc.',
                'BlueRidge Ventures LLC', 'Crestview Holdings Inc.', 'Pinnacle Services Corp.',
            ],
            'sample_phones' => [
                '+1 (212) 555-0191', '+1 (512) 555-0142', '+1 (312) 555-0173', '+1 (415) 555-0184',
                '+1 (404) 555-0165', '+1 (617) 555-0126', '+1 (206) 555-0157', '+1 (303) 555-0138',
            ],
            'sample_tax_ids' => [
                '45-2918374', '82-1947562', '37-8492015', '61-5029384',
                '29-7384910', '94-6102847',
            ],
        ],

        'GB' => [
            'code' => 'GB',
            'name' => 'United Kingdom',
            'currency_code' => 'GBP',
            'currency_symbol' => '£',
            'currency_locale' => 'en_GB',
            'faker_locale' => 'en_GB',
            'timezone' => 'Europe/London',
            'phone_code' => '+44',
            'tax_label' => 'VAT',
            'tax_id_label' => 'VAT Reg No.',
            'tax_rate' => 20.0,
            'price_multiplier' => 0.015,
            'default_address' => [
                'street' => '22 Bishopsgate, Level 10',
                'city' => 'London',
                'state' => 'Greater London',
                'postal_code' => 'EC2N 4BQ',
                'country' => 'United Kingdom',
                'phone' => '+44 20 7946 0958',
                'tax_id' => 'GB123456789',
            ],
            'sample_locations' => [
                ['street' => '14 Finsbury Square', 'city' => 'London', 'state' => 'Greater London', 'postal_code' => 'EC2A 1BR'],
                ['street' => '55 King Street', 'city' => 'Manchester', 'state' => 'Greater Manchester', 'postal_code' => 'M2 4LQ'],
                ['street' => '10 Colmore Row', 'city' => 'Birmingham', 'state' => 'West Midlands', 'postal_code' => 'B3 2QD'],
                ['street' => '24 George Street', 'city' => 'Edinburgh', 'state' => 'Scotland', 'postal_code' => 'EH2 2PF'],
                ['street' => '18 Park Row', 'city' => 'Leeds', 'state' => 'West Yorkshire', 'postal_code' => 'LS1 5JA'],
                ['street' => '40 Queen Square', 'city' => 'Bristol', 'state' => 'Bristol', 'postal_code' => 'BS1 4QP'],
                ['street' => '100 West George Street', 'city' => 'Glasgow', 'state' => 'Scotland', 'postal_code' => 'G2 1PP'],
                ['street' => '8 Grey Street', 'city' => 'Newcastle', 'state' => 'Tyne and Wear', 'postal_code' => 'NE1 6AE'],
            ],
            'sample_people' => [
                'Oliver Hughes', 'Amelia Davies', 'George Evans', 'Isla Wright',
                'Harry Edwards', 'Freya Walker', 'Jack Robinson', 'Emily Thompson',
                'Arthur White', 'Grace Hall', 'Leo Clarke', 'Poppy Turner',
            ],
            'sample_companies' => [
                'Thames Valley Operations Ltd', 'Albion Commercial Services Ltd', 'Meridian UK Partners Ltd',
                'Crownbridge Ventures Ltd', 'Sterling Trade Group Ltd', 'Pinnacle Britain Ltd',
            ],
            'sample_phones' => [
                '+44 20 7946 0111', '+44 161 496 0222', '+44 121 496 0333', '+44 131 496 0444',
                '+44 113 496 0555', '+44 117 496 0666', '+44 141 496 0777', '+44 191 496 0888',
            ],
            'sample_tax_ids' => [
                'GB294857123', 'GB847291045', 'GB519283746', 'GB673829104',
                'GB402938475', 'GB738291640',
            ],
        ],

        'AE' => [
            'code' => 'AE',
            'name' => 'United Arab Emirates',
            'currency_code' => 'AED',
            'currency_symbol' => 'AED ',
            'currency_locale' => 'en_AE',
            'faker_locale' => 'en_US',
            'timezone' => 'Asia/Dubai',
            'phone_code' => '+971',
            'tax_label' => 'VAT',
            'tax_id_label' => 'TRN',
            'tax_rate' => 5.0,
            'price_multiplier' => 0.06,
            'default_address' => [
                'street' => 'Office 1402, Boulevard Plaza Tower 1, Downtown',
                'city' => 'Dubai',
                'state' => 'Dubai',
                'postal_code' => '00000',
                'country' => 'United Arab Emirates',
                'phone' => '+971 4 555 0190',
                'tax_id' => '100234567800003',
            ],
            'sample_locations' => [
                ['street' => 'Business Bay, Executive Tower B', 'city' => 'Dubai', 'state' => 'Dubai', 'postal_code' => '00000'],
                ['street' => 'Al Maryah Island, Galleria Tower', 'city' => 'Abu Dhabi', 'state' => 'Abu Dhabi', 'postal_code' => '00000'],
                ['street' => 'Al Majaz Waterfront, Corniche St', 'city' => 'Sharjah', 'state' => 'Sharjah', 'postal_code' => '00000'],
                ['street' => 'Jumeirah Lakes Towers, Cluster D', 'city' => 'Dubai', 'state' => 'Dubai', 'postal_code' => '00000'],
                ['street' => 'Dubai Marina, Marina Plaza', 'city' => 'Dubai', 'state' => 'Dubai', 'postal_code' => '00000'],
                ['street' => 'Corniche Road, Etihad Towers', 'city' => 'Abu Dhabi', 'state' => 'Abu Dhabi', 'postal_code' => '00000'],
                ['street' => 'Al Nuaimiya Business Center', 'city' => 'Ajman', 'state' => 'Ajman', 'postal_code' => '00000'],
                ['street' => 'Al Nakheel Commercial Avenue', 'city' => 'Ras Al Khaimah', 'state' => 'Ras Al Khaimah', 'postal_code' => '00000'],
            ],
            'sample_people' => [
                'Omar Al Mansoori', 'Fatima Al Hashimi', 'Tariq Haddad', 'Layla Al Suwaidi',
                'Khalid Al Nuaimi', 'Nadia Al Zaabi', 'Zaid Al Maktoum', 'Mariam Al Dhaheri',
                'Sami Khoury', 'Aisha Al Falasi', 'Hassan Al Mazrouei', 'Reem Al Shamsi',
            ],
            'sample_companies' => [
                'Crescent Gulf Trading LLC', 'Emirates Meridian Services LLC', 'Oasis Ventures FZE',
                'Al Noor Commercial Group LLC', 'Skyline Business Solutions LLC', 'Pearl Coast Enterprises LLC',
            ],
            'sample_phones' => [
                '+971 50 555 0112', '+971 52 555 0223', '+971 55 555 0334', '+971 56 555 0445',
                '+971 54 555 0556', '+971 58 555 0667', '+971 50 555 0778', '+971 52 555 0889',
            ],
            'sample_tax_ids' => [
                '100345678900003', '100456789000003', '100567890100003', '100678901200003',
                '100789012300003', '100890123400003',
            ],
        ],

        'AU' => [
            'code' => 'AU',
            'name' => 'Australia',
            'currency_code' => 'AUD',
            'currency_symbol' => 'A$',
            'currency_locale' => 'en_AU',
            'faker_locale' => 'en_AU',
            'timezone' => 'Australia/Sydney',
            'phone_code' => '+61',
            'tax_label' => 'GST',
            'tax_id_label' => 'ABN',
            'tax_rate' => 10.0,
            'price_multiplier' => 0.025,
            'default_address' => [
                'street' => 'Level 18, 123 Pitt Street',
                'city' => 'Sydney',
                'state' => 'NSW',
                'postal_code' => '2000',
                'country' => 'Australia',
                'phone' => '+61 2 8000 1234',
                'tax_id' => '51 824 753 556',
            ],
            'sample_locations' => [
                ['street' => '200 George Street', 'city' => 'Sydney', 'state' => 'NSW', 'postal_code' => '2000'],
                ['street' => '120 Collins Street', 'city' => 'Melbourne', 'state' => 'VIC', 'postal_code' => '3000'],
                ['street' => '111 Eagle Street', 'city' => 'Brisbane', 'state' => 'QLD', 'postal_code' => '4000'],
                ['street' => '108 St Georges Terrace', 'city' => 'Perth', 'state' => 'WA', 'postal_code' => '6000'],
                ['street' => '91 King William Street', 'city' => 'Adelaide', 'state' => 'SA', 'postal_code' => '5000'],
                ['street' => '15 London Circuit', 'city' => 'Canberra', 'state' => 'ACT', 'postal_code' => '2601'],
                ['street' => '85 Macquarie Street', 'city' => 'Hobart', 'state' => 'TAS', 'postal_code' => '7000'],
                ['street' => '19 Smith Street Mall', 'city' => 'Darwin', 'state' => 'NT', 'postal_code' => '0800'],
            ],
            'sample_people' => [
                'Lachlan Cooper', 'Chloe Bennett', 'Jack Harrison', 'Ruby Mitchell',
                'Cooper Kelly', 'Matilda Reid', 'Henry Walsh', 'Zoe Campbell',
                'William Fraser', 'Sienna Murray', 'Thomas Scott', 'Hannah Stewart',
            ],
            'sample_companies' => [
                'Southern Cross Operations Pty Ltd', 'Harbourview Commercial Pty Ltd', 'Meridian ANZ Pty Ltd',
                'Pacific Ridge Ventures Pty Ltd', 'Bayside Services Group Pty Ltd', 'Pinnacle Australia Pty Ltd',
            ],
            'sample_phones' => [
                '+61 412 555 101', '+61 413 555 202', '+61 414 555 303', '+61 415 555 404',
                '+61 416 555 505', '+61 417 555 606', '+61 418 555 707', '+61 419 555 808',
            ],
            'sample_tax_ids' => [
                '53 004 085 616', '34 128 490 215', '72 619 304 881', '19 482 751 390',
                '88 301 942 567', '41 756 283 904',
            ],
        ],

        'CA' => [
            'code' => 'CA',
            'name' => 'Canada',
            'currency_code' => 'CAD',
            'currency_symbol' => 'C$',
            'currency_locale' => 'en_CA',
            'faker_locale' => 'en_CA',
            'timezone' => 'America/Toronto',
            'phone_code' => '+1',
            'tax_label' => 'GST/HST',
            'tax_id_label' => 'BN/GST',
            'tax_rate' => 13.0,
            'price_multiplier' => 0.025,
            'default_address' => [
                'street' => '181 Bay Street, Suite 2400',
                'city' => 'Toronto',
                'state' => 'ON',
                'postal_code' => 'M5J 2T3',
                'country' => 'Canada',
                'phone' => '+1 (416) 555-0180',
                'tax_id' => '12345 6789 RT0001',
            ],
            'sample_locations' => [
                ['street' => '100 King Street West', 'city' => 'Toronto', 'state' => 'ON', 'postal_code' => 'M5X 1A9'],
                ['street' => '1055 West Georgia Street', 'city' => 'Vancouver', 'state' => 'BC', 'postal_code' => 'V6E 3P3'],
                ['street' => '1000 Rue de la Gauchetière O', 'city' => 'Montreal', 'state' => 'QC', 'postal_code' => 'H3B 4W5'],
                ['street' => '225 6 Avenue SW', 'city' => 'Calgary', 'state' => 'AB', 'postal_code' => 'T2P 1N2'],
                ['street' => '99 Bank Street', 'city' => 'Ottawa', 'state' => 'ON', 'postal_code' => 'K1P 6B9'],
                ['street' => '10180 101 Street NW', 'city' => 'Edmonton', 'state' => 'AB', 'postal_code' => 'T5J 3S4'],
                ['street' => '201 Portage Avenue', 'city' => 'Winnipeg', 'state' => 'MB', 'postal_code' => 'R3B 3K6'],
                ['street' => '1959 Upper Water Street', 'city' => 'Halifax', 'state' => 'NS', 'postal_code' => 'B3J 3N2'],
            ],
            'sample_people' => [
                'Liam Tremblay', 'Emma Gagnon', 'Noah Roy', 'Olivia Bouchard',
                'Lucas Gauthier', 'Charlotte Morin', 'Benjamin Lavoie', 'Amelia Fortin',
                'Ethan Pelletier', 'Sophia Belanger', 'Nathan Ross', 'Claire MacLeod',
            ],
            'sample_companies' => [
                'Maple Leaf Operations Inc.', 'Northern Horizon Services Ltd.', 'Meridian Canada Corp.',
                'Great Lakes Ventures Inc.', 'Pacific Crest Holdings Ltd.', 'Pinnacle North Group Inc.',
            ],
            'sample_phones' => [
                '+1 (416) 555-0115', '+1 (604) 555-0126', '+1 (514) 555-0137', '+1 (403) 555-0148',
                '+1 (613) 555-0159', '+1 (780) 555-0160', '+1 (204) 555-0171', '+1 (902) 555-0182',
            ],
            'sample_tax_ids' => [
                '84920 1736 RT0001', '73619 2845 RT0001', '61948 3720 RT0001', '52837 4916 RT0001',
                '41726 5839 RT0001', '39615 7482 RT0001',
            ],
        ],
    ],
];
