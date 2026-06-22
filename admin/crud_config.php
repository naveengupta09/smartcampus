<?php
// Declarative CRUD Schema Configurations

return [
    'sliders' => [
        'table' => 'sliders',
        'title' => 'Hero Slider',
        'plural_title' => 'Hero Sliders',
        'list_fields' => ['image', 'title_large', 'order', 'is_active'],
        'fields' => [
            'image' => ['label' => 'Slider Image', 'type' => 'image', 'dir' => 'uploads/sliders', 'required' => true],
            'badge' => ['label' => 'Badge Text (Top)', 'type' => 'text', 'required' => false],
            'title_small' => ['label' => 'Small Title Headline', 'type' => 'text', 'required' => false],
            'title_large' => ['label' => 'Main Large Title', 'type' => 'text', 'required' => true],
            'description' => ['label' => 'Description paragraph', 'type' => 'textarea', 'required' => false],
            'btn1_text' => ['label' => 'Button 1 Text', 'type' => 'text', 'required' => false],
            'btn1_link' => ['label' => 'Button 1 URL', 'type' => 'text', 'required' => false],
            'btn2_text' => ['label' => 'Button 2 Text', 'type' => 'text', 'required' => false],
            'btn2_link' => ['label' => 'Button 2 URL', 'type' => 'text', 'required' => false],
            'order' => ['label' => 'Display Order Sort', 'type' => 'number', 'required' => true, 'default' => 0],
            'is_active' => [
                'label' => 'Active Status', 
                'type' => 'text_datalist', 
                'options' => ['1' => 'Active', '0' => 'Inactive'],
                'required' => true,
                'default' => '1'
            ]
        ]
    ],
    
    'courses' => [
        'table' => 'courses',
        'title' => 'Home Course',
        'plural_title' => 'Home Courses',
        'list_fields' => ['image', 'name', 'code', 'intake', 'order'],
        'fields' => [
            'name' => ['label' => 'Course Name', 'type' => 'text', 'required' => true],
            'code' => ['label' => 'Course Code', 'type' => 'text', 'required' => false],
            'top_badge_text' => ['label' => 'Top Badge Label', 'type' => 'text', 'required' => false],
            'badge' => ['label' => 'Corner Badge Text', 'type' => 'text', 'required' => false],
            'icon' => ['label' => 'FontAwesome Icon Class', 'type' => 'text', 'required' => false, 'placeholder' => 'fa-solid fa-code'],
            'description' => ['label' => 'Short Summary Description', 'type' => 'textarea', 'required' => false],
            'image' => ['label' => 'Course Banner Image', 'type' => 'image', 'dir' => 'uploads/courses', 'required' => false],
            'duration' => ['label' => 'Course Duration (e.g. 3 Years)', 'type' => 'text', 'required' => false],
            'eligibility' => ['label' => 'Eligibility criteria text', 'type' => 'text', 'required' => false],
            'fee' => ['label' => 'Average Annual Fee', 'type' => 'text', 'required' => false],
            'intake' => ['label' => 'Approved Student Intake Seats', 'type' => 'number', 'required' => true, 'default' => 0],
            'btn_text' => ['label' => 'Action Button Text', 'type' => 'text', 'required' => true, 'default' => 'Explore'],
            'btn_link' => ['label' => 'Action Button Link URL', 'type' => 'text', 'required' => false],
            'tag1' => ['label' => 'Feature Tag 1', 'type' => 'text', 'required' => false],
            'tag2' => ['label' => 'Feature Tag 2', 'type' => 'text', 'required' => false],
            'tag3' => ['label' => 'Feature Tag 3', 'type' => 'text', 'required' => false],
            'highlight1' => ['label' => 'Highlight Point 1', 'type' => 'text', 'required' => false],
            'highlight2' => ['label' => 'Highlight Point 2', 'type' => 'text', 'required' => false],
            'highlight3' => ['label' => 'Highlight Point 3', 'type' => 'text', 'required' => false],
            'highlight4' => ['label' => 'Highlight Point 4', 'type' => 'text', 'required' => false],
            'order' => ['label' => 'Sort Order', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'facilities' => [
        'table' => 'facilities',
        'title' => 'Facility',
        'plural_title' => 'Facilities',
        'list_fields' => ['image', 'title', 'type', 'order', 'is_active'],
        'fields' => [
            'title' => ['label' => 'Facility Title', 'type' => 'text', 'required' => true],
            'type' => [
                'label' => 'Facility Group Category', 
                'type' => 'select', 
                'options' => ['main' => 'Main Layout', 'academic' => 'Academic Facility', 'campus' => 'Campus Facility'], 
                'required' => true,
                'default' => 'main'
            ],
            'badge' => ['label' => 'Status Badge Label', 'type' => 'text', 'required' => false],
            'icon' => ['label' => 'Icon Class Name (FontAwesome)', 'type' => 'text', 'required' => false],
            'description' => ['label' => 'Detailed Description text', 'type' => 'textarea', 'required' => false],
            'image' => ['label' => 'Facility Photo', 'type' => 'image', 'dir' => 'uploads/facilities', 'required' => false],
            'order' => ['label' => 'Sort Order', 'type' => 'number', 'required' => true, 'default' => 0],
            'is_active' => [
                'label' => 'Show on Web', 
                'type' => 'select', 
                'options' => ['1' => 'Yes (Show)', '0' => 'No (Hide)'],
                'required' => true,
                'default' => '1'
            ]
        ]
    ],

    'galleries' => [
        'table' => 'galleries',
        'title' => 'Gallery Image',
        'plural_title' => 'Photo Gallery',
        'list_fields' => ['image_path', 'title', 'category'],
        'fields' => [
            'title' => ['label' => 'Image Title / Label', 'type' => 'text', 'required' => true],
            'category' => [
                'label' => 'Gallery Category Tab', 
                'type' => 'select', 
                'options' => [
                    'Campus' => 'Campus',
                    'Library' => 'Library',
                    'Labs' => 'Labs',
                    'Reception' => 'Reception'
                ], 
                'dynamic_distinct' => ['table' => 'galleries', 'column' => 'category'],
                'placeholder' => 'Type or select category, e.g. Campus',
                'required' => true
            ],
            'image_path' => ['label' => 'Gallery Photo File', 'type' => 'image', 'dir' => 'uploads/gallery', 'required' => true]
        ]
    ],

    'recruiters' => [
        'table' => 'recruiters',
        'title' => 'Placement Recruiter',
        'plural_title' => 'Recruiters & Partners',
        'list_fields' => ['logo_path', 'company_name', 'order', 'is_active'],
        'fields' => [
            'company_name' => ['label' => 'Company Name', 'type' => 'text', 'required' => true],
            'logo_path' => ['label' => 'Company Logo Brand', 'type' => 'image', 'dir' => 'uploads/recruiters', 'required' => true],
            'order' => ['label' => 'Sort Order', 'type' => 'number', 'required' => true, 'default' => 0],
            'is_active' => [
                'label' => 'Status Active', 
                'type' => 'select', 
                'options' => ['1' => 'Active', '0' => 'Inactive'],
                'required' => true,
                'default' => '1'
            ]
        ]
    ],

    'testimonials' => [
        'table' => 'testimonials',
        'title' => 'Alumni Testimonial',
        'plural_title' => 'Alumni Testimonials',
        'list_fields' => ['image', 'name', 'course', 'order', 'is_active'],
        'fields' => [
            'name' => ['label' => 'Alumni Student Name', 'type' => 'text', 'required' => true],
            'course' => ['label' => 'Class / Course details (e.g. BCA Class of 2024)', 'type' => 'text', 'required' => false],
            'quote' => ['label' => 'Testimonial Quote text', 'type' => 'textarea', 'required' => true],
            'image' => ['label' => 'Alumni Profile Photo', 'type' => 'image', 'dir' => 'uploads/testimonials', 'required' => false],
            'order' => ['label' => 'Sort Order', 'type' => 'number', 'required' => true, 'default' => 0],
            'is_active' => [
                'label' => 'Active Status', 
                'type' => 'select', 
                'options' => ['1' => 'Show', '0' => 'Hide'],
                'required' => true,
                'default' => '1'
            ]
        ]
    ],

    'faqs' => [
        'table' => 'faqs',
        'title' => 'FAQ',
        'plural_title' => 'Frequently Asked Questions (FAQs)',
        'list_fields' => ['question', 'category', 'order', 'is_active'],
        'fields' => [
            'category' => [
                'label' => 'FAQ Category Section', 
                'type' => 'select', 
                'options' => [
                    'about' => 'About College',
                    'course' => 'Course Details',
                    'admission' => 'Admission Enquiries',
                    'career' => 'Career & Future',
                    'placement' => 'Placement'
                ], 
                'required' => true,
                'default' => 'about'
            ],
            'question' => ['label' => 'FAQ Question text', 'type' => 'textarea', 'required' => true],
            'answer' => ['label' => 'FAQ Answer text explanation', 'type' => 'textarea', 'required' => true],
            'order' => ['label' => 'Sort Order', 'type' => 'number', 'required' => true, 'default' => 0],
            'is_active' => [
                'label' => 'Active Status', 
                'type' => 'select', 
                'options' => ['1' => 'Visible', '0' => 'Hidden'],
                'required' => true,
                'default' => '1'
            ]
        ]
    ],

    'team_members' => [
        'table' => 'team_members',
        'title' => 'Leadership Director',
        'plural_title' => 'College Leadership Team',
        'list_fields' => ['image', 'name', 'designation', 'order', 'is_active'],
        'fields' => [
            'name' => ['label' => 'Director / Leader Name', 'type' => 'text', 'required' => true],
            'designation' => ['label' => 'Designation Position', 'type' => 'text', 'required' => true],
            'message' => ['label' => 'Personal Message Desk Speech', 'type' => 'textarea', 'required' => false],
            'image' => ['label' => 'Profile Picture Photo', 'type' => 'image', 'dir' => 'uploads/team', 'required' => false],
            'facebook_url' => ['label' => 'Facebook Profile URL', 'type' => 'text', 'required' => false],
            'twitter_url' => ['label' => 'Twitter / X URL', 'type' => 'text', 'required' => false],
            'linkedin_url' => ['label' => 'LinkedIn Profile URL', 'type' => 'text', 'required' => false],
            'order' => ['label' => 'Sort Order Placement', 'type' => 'number', 'required' => true, 'default' => 0],
            'is_active' => [
                'label' => 'Active Status', 
                'type' => 'select', 
                'options' => ['1' => 'Active', '0' => 'Inactive'],
                'required' => true,
                'default' => '1'
            ]
        ]
    ],

    'academic_contents' => [
        'table' => 'academic_contents',
        'title' => 'Academic Resource Text',
        'plural_title' => 'Academic Page Content',
        'list_fields' => ['title', 'type', 'order'],
        'fields' => [
            'title' => ['label' => 'Block Title', 'type' => 'text', 'required' => true],
            'type' => [
                'label' => 'Academic Category Section',
                'type' => 'select',
                'options' => [
                    'syllabus' => 'Core Curriculum Card',
                    'methodology' => 'Teaching Methodology Card',
                    'policy' => 'Academic Policy Card',
                    'download' => 'Academic Resource Download',
                    'ug_syllabus' => 'UG Program Syllabus Text',
                    'pg_syllabus' => 'PG Program Syllabus Text',
                    'academic_calendar' => 'Academic Calendar Section',
                    'faculty_overview' => 'Faculty Section Overview Paragraph'
                ],
                'required' => true
            ],
            'description' => ['label' => 'Description Body Text Content', 'type' => 'textarea', 'required' => false],
            'icon' => ['label' => 'Icon Class Name (FontAwesome)', 'type' => 'text', 'required' => false],
            'file_path' => ['label' => 'Attached Document Resource File', 'type' => 'file', 'dir' => 'uploads/academics', 'required' => false],
            'order' => ['label' => 'Sort Order Placement', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'faculties' => [
        'table' => 'faculties',
        'title' => 'Faculty Professor',
        'plural_title' => 'Faculty Staff',
        'list_fields' => ['image', 'name', 'designation', 'department', 'order'],
        'fields' => [
            'name' => ['label' => 'Professor Name', 'type' => 'text', 'required' => true],
            'designation' => ['label' => 'Designation (e.g. Assistant Professor)', 'type' => 'text', 'required' => true],
            'department' => ['label' => 'Academic Department (e.g. Computer Application)', 'type' => 'text', 'required' => false],
            'qualification' => ['label' => 'Education Qualification (e.g. MCA, Ph.D)', 'type' => 'text', 'required' => false],
            'image' => ['label' => 'Faculty Profile Picture', 'type' => 'image', 'dir' => 'uploads/faculty', 'required' => false],
            'order' => ['label' => 'Display Sort Order', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'documents' => [
        'table' => 'documents',
        'title' => 'Regulation Document',
        'plural_title' => 'Regulation Documents & IIQA',
        'list_fields' => ['title', 'category', 'is_active', 'order'],
        'fields' => [
            'title' => ['label' => 'Document File Label / Name', 'type' => 'text', 'required' => true],
            'description' => ['label' => 'Short explanatory notice description', 'type' => 'textarea', 'required' => false],
            'category' => [
                'label' => 'Regulatory Document Category',
                'type' => 'text_datalist',
                'options' => [
                    'Regulatory Approvals' => 'Regulatory Approvals',
                    'University Affiliation' => 'University Affiliation',
                    'Admissions & Forms' => 'Admissions & Forms',
                    'Mandatory Disclosures' => 'Mandatory Disclosures',
                    'IIQA Documents' => 'IIQA Documents'
                ],
                'dynamic_distinct' => ['table' => 'document_categories', 'column' => 'name'],
                'placeholder' => 'Select or type category, e.g. Anti-Ragging Affidavits',
                'required' => true
            ],
            'file_path' => ['label' => 'Select PDF Document', 'type' => 'file', 'dir' => 'uploads/documents', 'required' => true],
            'icon' => ['label' => 'FontAwesome Icon Class', 'type' => 'text', 'required' => false, 'default' => 'fa-solid fa-file-pdf'],
            'is_active' => [
                'label' => 'Visible on Frontend',
                'type' => 'select',
                'options' => ['1' => 'Yes (Show)', '0' => 'No (Hide)'],
                'required' => true,
                'default' => '1'
            ],
            'order' => ['label' => 'Display Order Place', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'document_categories' => [
        'table' => 'document_categories',
        'title' => 'Regulatory Document Category',
        'plural_title' => 'Regulatory Document Categories',
        'list_fields' => ['name', 'slug', 'icon', 'is_active', 'order'],
        'fields' => [
            'name' => ['label' => 'Category Name', 'type' => 'text', 'required' => true, 'placeholder' => 'e.g. Regulatory Approvals'],
            'slug' => ['label' => 'Category Slug', 'type' => 'text', 'required' => false, 'placeholder' => 'Auto from name, e.g. regulatory-approvals'],
            'description' => ['label' => 'Short Description', 'type' => 'textarea', 'required' => false],
            'icon' => ['label' => 'FontAwesome Icon Class', 'type' => 'text', 'required' => false, 'default' => 'fa-solid fa-folder'],
            'is_active' => [
                'label' => 'Show in Documents Category List?',
                'type' => 'select',
                'options' => ['1' => 'Visible', '0' => 'Hidden'],
                'required' => true,
                'default' => '1'
            ],
            'order' => ['label' => 'Display Sort Order', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'professional_programs' => [
        'table' => 'professional_programs',
        'title' => 'Academic Program',
        'plural_title' => 'Academic Programs',
        'list_fields' => ['name', 'code', 'duration', 'fee_display_mode', 'fee_default_tab', 'order'],
        'fields' => [
            'name' => ['label' => 'Program Full Name (e.g. Master of Computer Applications)', 'type' => 'text', 'required' => true],
            'code' => ['label' => 'Program Code Shortcut (e.g. MCA)', 'type' => 'text', 'required' => true],
            'badge' => ['label' => 'Branding Corner Badge', 'type' => 'text', 'required' => false],
            'icon' => ['label' => 'FontAwesome Icon class name', 'type' => 'text', 'required' => false],
            'description' => ['label' => 'Full Course Overview Description text', 'type' => 'textarea', 'required' => false],
            'duration' => ['label' => 'Standard Program Duration (e.g. 2 Years)', 'type' => 'text', 'required' => false],
            'fee_display_mode' => [
                'label' => 'Course Fee Details Display',
                'type' => 'select',
                'options' => [
                    'both' => 'Show Yearly + Semester Wise',
                    'yearly' => 'Show Yearly Only',
                    'semester' => 'Show Semester Wise Only'
                ],
                'required' => true,
                'default' => 'both'
            ],
            'fee_default_tab' => [
                'label' => 'Default Fee Tab When Both Are Shown',
                'type' => 'select',
                'options' => [
                    'yearly' => 'Yearly Default',
                    'semester' => 'Semester Wise Default'
                ],
                'required' => true,
                'default' => 'yearly'
            ],
            'highlight1' => ['label' => 'Program USP Highlight 1', 'type' => 'text', 'required' => false],
            'highlight2' => ['label' => 'Program USP Highlight 2', 'type' => 'text', 'required' => false],
            'highlight3' => ['label' => 'Program USP Highlight 3', 'type' => 'text', 'required' => false],
            'highlight4' => ['label' => 'Program USP Highlight 4', 'type' => 'text', 'required' => false],
            'btn_text' => ['label' => 'Enroll Button Text label', 'type' => 'text', 'required' => false, 'default' => 'Apply Online'],
            'btn_link' => ['label' => 'Enroll Action URL', 'type' => 'text', 'required' => false, 'default' => 'contact'],
            'order' => ['label' => 'Display Sort Order', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'curriculums' => [
        'table' => 'curricula',
        'title' => 'Semester Curriculum',
        'plural_title' => 'Curriculum Lists',
        'list_fields' => ['professional_program_id', 'semester_name', 'order'],
        'fields' => [
            'professional_program_id' => [
                'label' => 'Target Academic Program',
                'type' => 'select_relation',
                'relation' => [
                    'table' => 'professional_programs',
                    'key' => 'id',
                    'value' => 'name'
                ],
                'required' => true
            ],
            'semester_name' => ['label' => 'Semester Name Title (e.g. Semester I)', 'type' => 'text', 'required' => true],
            'subjects' => [
                'label' => 'Subject Lists (JSON / Comma Separated or Plaintext)', 
                'type' => 'textarea', 
                'required' => true,
                'placeholder' => 'Enter subjects separated by comma or new lines.'
            ],
            'order' => ['label' => 'Semester Order Sort', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'program_fees' => [
        'table' => 'program_fees',
        'title' => 'Course Fee Row',
        'plural_title' => 'Course Fee Details',
        'list_fields' => ['professional_program_id', 'fee_type', 'year_title', 'academic_year', 'amount', 'order'],
        'fields' => [
            'professional_program_id' => [
                'label' => 'Target Academic Program',
                'type' => 'select_relation',
                'relation' => [
                    'table' => 'professional_programs',
                    'key' => 'id',
                    'value' => 'name'
                ],
                'required' => true
            ],
            'fee_type' => [
                'label' => 'Fee Display Type',
                'type' => 'select',
                'options' => [
                    'yearly' => 'Yearly Fee',
                    'semester' => 'Semester Wise Fee'
                ],
                'required' => true,
                'default' => 'yearly'
            ],
            'year_title' => ['label' => 'Year Title Headline (e.g. 1st Year Fees)', 'type' => 'text', 'required' => true],
            'academic_year' => ['label' => 'Academic Year Batch (e.g. 2026-2027)', 'type' => 'text', 'required' => false],
            'amount' => ['label' => 'Fees Charge Amount (INR)', 'type' => 'text', 'required' => true],
            'icon' => ['label' => 'FontAwesome Icon Class', 'type' => 'text', 'required' => false, 'default' => 'fa-solid fa-indian-rupee-sign'],
            'color_theme' => [
                'label' => 'Display Color Theme Accent',
                'type' => 'select',
                'options' => [
                    'blue' => 'Blue Theme',
                    'green' => 'Green Theme',
                    'purple' => 'Purple Theme',
                    'indigo' => 'Indigo Theme',
                    'emerald' => 'Emerald Theme',
                    'amber' => 'Amber Theme',
                    'rose' => 'Rose Theme',
                    'total' => 'Total / Highlight Theme'
                ],
                'required' => true,
                'default' => 'blue'
            ],
            'order' => ['label' => 'Display Order Sort', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'program_other_fees' => [
        'table' => 'program_other_fees',
        'title' => 'Other Fee',
        'plural_title' => 'Other Fees',
        'list_fields' => ['professional_program_id', 'title', 'amount', 'fee_frequency', 'is_refundable', 'order'],
        'fields' => [
            'professional_program_id' => [
                'label' => 'Target Academic Program',
                'type' => 'select_relation',
                'relation' => [
                    'table' => 'professional_programs',
                    'key' => 'id',
                    'value' => 'name'
                ],
                'required' => true
            ],
            'title' => ['label' => 'Other Fee Name (e.g. Internal Examination Fee)', 'type' => 'text', 'required' => true],
            'amount' => ['label' => 'Fee Amount (Optional)', 'type' => 'text', 'required' => false, 'placeholder' => 'e.g. ₹2,000 or As per university norms'],
            'fee_frequency' => [
                'label' => 'Fee Frequency / Type',
                'type' => 'select',
                'options' => [
                    'one_time' => 'One Time',
                    'per_year' => 'Per Year',
                    'per_semester' => 'Per Semester',
                    'per_month' => 'Per Month',
                    'refundable_deposit' => 'Refundable Deposit',
                    'optional' => 'Optional / If Applicable'
                ],
                'required' => true,
                'default' => 'one_time'
            ],
            'is_refundable' => [
                'label' => 'Refundable?',
                'type' => 'select',
                'options' => ['0' => 'No', '1' => 'Yes'],
                'required' => true,
                'default' => '0'
            ],
            'description' => ['label' => 'Short Note / Terms', 'type' => 'textarea', 'required' => false, 'placeholder' => 'e.g. Payable before semester exam form submission.'],
            'color_theme' => [
                'label' => 'Display Color Theme',
                'type' => 'select',
                'options' => [
                    'blue' => 'Blue Theme',
                    'green' => 'Green Theme',
                    'purple' => 'Purple Theme',
                    'indigo' => 'Indigo Theme',
                    'emerald' => 'Emerald Theme',
                    'amber' => 'Amber Theme',
                    'rose' => 'Rose Theme'
                ],
                'required' => true,
                'default' => 'amber'
            ],
            'order' => ['label' => 'Sort Order Position', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'payment_options' => [
        'table' => 'payment_options',
        'title' => 'Fee Payment Option',
        'plural_title' => 'Payment Options',
        'list_fields' => ['professional_program_id', 'title', 'description', 'color_theme', 'is_active', 'order', 'updated_at'],
        'fields' => [
            'professional_program_id' => [
                'label' => 'Target Academic Program',
                'type' => 'select_relation',
                'relation' => [
                    'table' => 'professional_programs',
                    'key' => 'id',
                    'value' => 'name'
                ],
                'required' => true
            ],
            'title' => ['label' => 'Payment Scheme Name (e.g. Semester Wise)', 'type' => 'text', 'required' => true],
            'description' => ['label' => 'Brief Scheme terms description', 'type' => 'text', 'required' => false],
            'color_theme' => [
                'label' => 'Design Color Theme Accent',
                'type' => 'select',
                'options' => [
                    'blue' => 'Blue Theme',
                    'green' => 'Green Theme',
                    'purple' => 'Purple Theme',
                    'indigo' => 'Indigo Theme',
                    'emerald' => 'Emerald Theme',
                    'amber' => 'Amber Theme',
                    'rose' => 'Rose Theme'
                ],
                'required' => true,
                'default' => 'blue'
            ],
            'is_active' => [
                'label' => 'Show on Frontend?',
                'type' => 'select',
                'options' => ['1' => 'Visible', '0' => 'Hidden'],
                'required' => true,
                'default' => '1'
            ],
            'order' => ['label' => 'Sort Order Position', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'footer_links' => [
        'table' => 'footer_links',
        'title' => 'Footer Link',
        'plural_title' => 'Footer Quick Links',
        'list_fields' => ['title', 'url', 'order', 'is_active'],
        'fields' => [
            'title' => ['label' => 'Quick Link Title Text', 'type' => 'text', 'required' => true],
            'url' => ['label' => 'Navigation Action Link Target URL', 'type' => 'text', 'required' => true, 'default' => '#'],
            'order' => ['label' => 'Sort Order', 'type' => 'number', 'required' => true, 'default' => 0],
            'is_active' => [
                'label' => 'Visible Status',
                'type' => 'select',
                'options' => ['1' => 'Visible', '0' => 'Hidden'],
                'required' => true,
                'default' => '1'
            ]
        ]
    ],

    'board_members' => [
        'table' => 'board_members',
        'title' => 'Committee Member',
        'plural_title' => 'Committee & Board Members',
        'list_fields' => ['name', 'type', 'designation', 'order'],
        'fields' => [
            'type' => [
                'label' => 'Assign Board Committee',
                'type' => 'select',
                'options' => [
                    'adc' => 'Anti-Discrimination Cell (ADC)',
                    'arc' => 'Anti-Ragging Committee (ARC)',
                    'gsc' => 'Gender Sensitization Cell (GSC)',
                    'iqac' => 'Internal Quality Assurance Cell (IQAC)'
                ],
                'required' => true
            ],
            'name' => ['label' => 'Full Member Name', 'type' => 'text', 'required' => true],
            'designation' => ['label' => 'Committee Designation (e.g. Representative of Civil Admn)', 'type' => 'text', 'required' => false],
            'institutional_role' => ['label' => 'College Position / Role (e.g. Chairman, Member)', 'type' => 'text', 'required' => false],
            'mobile_no' => ['label' => 'Mobile Contact No (Visible on site)', 'type' => 'text', 'required' => false],
            'email_id' => ['label' => 'Email Address ID (Visible on site)', 'type' => 'text', 'required' => false],
            'order' => ['label' => 'Display Order Placement', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'notices' => [
        'table' => 'notices',
        'title' => 'Announcement Notice',
        'plural_title' => 'Notice Board Updates',
        'list_fields' => ['title', 'category', 'date', 'file_path'],
        'fields' => [
            'title' => ['label' => 'Notice Headline Title', 'type' => 'text', 'required' => true],
            'category' => [
                'label' => 'Notice Category',
                'type' => 'text_datalist',
                'options' => [
                    'General' => 'General',
                    'Academic' => 'Academic',
                    'Exam' => 'Exam',
                    'Sports' => 'Sports'
                ],
                'dynamic_distinct' => ['table' => 'notice_categories', 'column' => 'name'],
                'placeholder' => 'Select or type category, e.g. Admission',
                'required' => true,
                'default' => 'General'
            ],
            'description' => ['label' => 'Short paragraph overview content', 'type' => 'textarea', 'required' => false],
            'date' => ['label' => 'Notice Date Announcement', 'type' => 'date', 'required' => true],
            'link' => ['label' => 'Direct External Link Redirect URL (Optional)', 'type' => 'text', 'required' => false],
            'file_path' => [
                'label' => 'Upload Notice File (PDF / JPG / PNG)',
                'type' => 'file',
                'dir' => 'uploads/notices',
                'required' => false,
                'allowed_extensions' => ['pdf', 'jpg', 'jpeg', 'png'],
                'allowed_mimes' => ['application/pdf', 'image/jpeg', 'image/png'],
                'accept' => '.pdf,.jpg,.jpeg,.png'
            ]
        ]
    ],

    'notice_categories' => [
        'table' => 'notice_categories',
        'title' => 'Notice Category',
        'plural_title' => 'Notice Categories',
        'list_fields' => ['name', 'slug', 'color_theme', 'is_active', 'order'],
        'fields' => [
            'name' => ['label' => 'Category Name', 'type' => 'text', 'required' => true, 'placeholder' => 'e.g. Admission'],
            'slug' => ['label' => 'Category Slug', 'type' => 'text', 'required' => false, 'placeholder' => 'Auto from name, e.g. admission'],
            'description' => ['label' => 'Short Description', 'type' => 'textarea', 'required' => false],
            'color_theme' => [
                'label' => 'Badge Color Theme',
                'type' => 'select',
                'options' => [
                    'blue' => 'Blue',
                    'green' => 'Green',
                    'purple' => 'Purple',
                    'amber' => 'Amber',
                    'rose' => 'Rose',
                    'slate' => 'Slate'
                ],
                'required' => true,
                'default' => 'blue'
            ],
            'is_active' => [
                'label' => 'Show in Notice Filter?',
                'type' => 'select',
                'options' => ['1' => 'Visible', '0' => 'Hidden'],
                'required' => true,
                'default' => '1'
            ],
            'order' => ['label' => 'Display Sort Order', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'news_events' => [
        'table' => 'news_events',
        'title' => 'News / Event',
        'plural_title' => 'News & Events Updates',
        'list_fields' => ['title', 'category', 'date', 'link', 'file_path'],
        'fields' => [
            'title' => ['label' => 'News Headline / Event Name', 'type' => 'text', 'required' => true],
            'category' => [
                'label' => 'Notice / Event Type',
                'type' => 'text_datalist',
                'options' => [
                    'General' => 'General',
                    'Academic' => 'Academic',
                    'Exam' => 'Exam',
                    'Admission' => 'Admission',
                    'Placement' => 'Placement',
                    'Event' => 'Event'
                ],
                'dynamic_distinct' => ['table' => 'news_events', 'column' => 'category'],
                'placeholder' => 'Select or type type, e.g. Placement',
                'required' => true,
                'default' => 'General'
            ],
            'description' => ['label' => 'Full Event description log details', 'type' => 'textarea', 'required' => false],
            'date' => ['label' => 'News Date Announcement', 'type' => 'date', 'required' => true],
            'link' => ['label' => 'Optional Action Link URL', 'type' => 'text', 'required' => false, 'placeholder' => 'e.g., notices, contact, or https://example.com'],
            'file_path' => [
                'label' => 'Upload News / Event File (PDF / JPG / PNG)',
                'type' => 'file',
                'dir' => 'uploads/news-events',
                'required' => false,
                'allowed_extensions' => ['pdf', 'jpg', 'jpeg', 'png'],
                'allowed_mimes' => ['application/pdf', 'image/jpeg', 'image/png'],
                'accept' => '.pdf,.jpg,.jpeg,.png'
            ]
        ]
    ],

    'course_year_cards' => [
        'table' => 'course_year_cards',
        'title' => 'Course Year Card',
        'plural_title' => 'Course Year Cards',
        'list_fields' => ['program_code', 'year_number', 'title', 'price'],
        'fields' => [
            'program_code' => [
                'label' => 'Program Code',
                'type' => 'select',
                'options' => [
                    'BCA' => 'BCA',
                    'BBA' => 'BBA',
                    'MCA' => 'MCA',
                    'MBA' => 'MBA'
                ],
                'required' => true
            ],
            'year_number' => [
                'label' => 'Year Number (e.g. 1, 2, 3)',
                'type' => 'number',
                'required' => true
            ],
            'title' => [
                'label' => 'Card Title (e.g. Foundation Year)',
                'type' => 'text',
                'required' => true
            ],
            'desc' => [
                'label' => 'Card Description (Syllabus summary)',
                'type' => 'textarea',
                'required' => true
            ],
            'badge' => [
                'label' => 'Badge Text (e.g. Foundation Year &mdash; Start Strong)',
                'type' => 'text',
                'required' => true
            ],
            'badge_icon' => [
                'label' => 'Badge FontAwesome Icon Class (e.g. fa-star, fa-bolt, fa-rocket)',
                'type' => 'text',
                'required' => true
            ],
            'badge_class' => [
                'label' => 'Badge Display Style Class',
                'type' => 'select',
                'options' => [
                    'bca-foundation-badge' => 'Foundation Year (Blue)',
                    'bca-core-badge' => 'Core Year (Amber)',
                    'bca-final-badge' => 'Final Year (Green)'
                ],
                'required' => true
            ],
            'image' => [
                'label' => 'Card Image Banner',
                'type' => 'image',
                'dir' => 'uploads/course_cards',
                'required' => false
            ],
            'price' => [
                'label' => 'Fee Amount Display (e.g. &#8377;1,04,800)',
                'type' => 'text',
                'required' => true
            ],
            'progress_text' => [
                'label' => 'Progress Text label (e.g. Year 1 of 3)',
                'type' => 'text',
                'required' => true
            ],
            'progress_pct' => [
                'label' => 'Progress Bar Percentage (e.g. 33, 50, 66, 100)',
                'type' => 'number',
                'required' => true
            ],
            'tag1_icon' => ['label' => 'Tag 1 FontAwesome Icon Class (e.g. fa-code)', 'type' => 'text', 'required' => false],
            'tag1_theme' => [
                'label' => 'Tag 1 Color Theme Accent',
                'type' => 'select',
                'options' => [
                    'blue' => 'Blue',
                    'purple' => 'Purple',
                    'green' => 'Green',
                    'orange' => 'Orange'
                ],
                'required' => false
            ],
            'tag1_text' => ['label' => 'Tag 1 Text Label', 'type' => 'text', 'required' => false],
            
            'tag2_icon' => ['label' => 'Tag 2 FontAwesome Icon Class', 'type' => 'text', 'required' => false],
            'tag2_theme' => [
                'label' => 'Tag 2 Color Theme Accent',
                'type' => 'select',
                'options' => [
                    'blue' => 'Blue',
                    'purple' => 'Purple',
                    'green' => 'Green',
                    'orange' => 'Orange'
                ],
                'required' => false
            ],
            'tag2_text' => ['label' => 'Tag 2 Text Label', 'type' => 'text', 'required' => false],
            
            'tag3_icon' => ['label' => 'Tag 3 FontAwesome Icon Class', 'type' => 'text', 'required' => false],
            'tag3_theme' => [
                'label' => 'Tag 3 Color Theme Accent',
                'type' => 'select',
                'options' => [
                    'blue' => 'Blue',
                    'purple' => 'Purple',
                    'green' => 'Green',
                    'orange' => 'Orange'
                ],
                'required' => false
            ],
            'tag3_text' => ['label' => 'Tag 3 Text Label', 'type' => 'text', 'required' => false],
            
            'order' => ['label' => 'Display Sort Order', 'type' => 'number', 'required' => true, 'default' => 0]
        ]
    ],

    'users' => [
        'table' => 'users',
        'title' => 'Super User Admin',
        'plural_title' => 'Admin Panel Users',
        'list_fields' => ['name', 'email', 'mobile'],
        'fields' => [
            'name' => ['label' => 'User Full Name', 'type' => 'text', 'required' => true],
            'email' => ['label' => 'Login Email Address (Unique)', 'type' => 'text', 'required' => true],
            'mobile' => ['label' => 'Login Mobile Number (Unique)', 'type' => 'text', 'required' => true],
            'password' => ['label' => 'System Password', 'type' => 'password', 'required' => false, 'placeholder' => 'Enter to update / change password'],
            'admin_pin' => ['label' => '6-Digit Login Verification PIN', 'type' => 'password_pin', 'required' => false, 'placeholder' => 'Enter 6 digits to change / update PIN']
        ]
    ]
];
