<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Setting;
use App\Models\Shift;
use App\Models\Client;
use App\Models\Site;
use App\Models\Guard;
use App\Models\GuardDocument;
use App\Models\Deployment;
use App\Models\DutyRoster;
use App\Models\Attendance;
use App\Models\AttendanceAudit;
use App\Models\Leave;
use App\Models\SalaryAdvance;
use App\Models\Payroll;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\EquipmentItem;
use App\Models\EquipmentAssignment;
use App\Models\Incident;
use App\Models\Expense;
use App\Models\AuditLog;
use App\Support\CountryProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();
        $seedCountry = CountryProfile::seedCode();
        $brandName = (string) config('branding.name', 'Security Operations Suite');
        $brandTagline = (string) config('branding.tagline', 'Security Guard & Patrol Management');
        $taxRate = CountryProfile::taxRate($seedCountry);
        $curSym = CountryProfile::currencySymbol($seedCountry);
        $curCode = CountryProfile::currencyCode($seedCountry);

        // 1. Users
        $admin = User::create([
            'name' => 'Agency Administrator',
            'email' => CountryProfile::demoEmail('admin'),
            'phone' => CountryProfile::phone($seedCountry),
            'role' => 'admin',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $hr = User::create([
            'name' => CountryProfile::samplePerson(0, $seedCountry),
            'email' => CountryProfile::demoEmail('hr'),
            'phone' => CountryProfile::samplePhone(0, $seedCountry),
            'role' => 'hr_manager',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $supervisor = User::create([
            'name' => CountryProfile::samplePerson(1, $seedCountry),
            'email' => CountryProfile::demoEmail('supervisor'),
            'phone' => CountryProfile::samplePhone(1, $seedCountry),
            'role' => 'site_supervisor',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $accountant = User::create([
            'name' => CountryProfile::samplePerson(2, $seedCountry),
            'email' => CountryProfile::demoEmail('accounts'),
            'phone' => CountryProfile::samplePhone(2, $seedCountry),
            'role' => 'accountant',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $operations = User::create([
            'name' => CountryProfile::samplePerson(3, $seedCountry),
            'email' => CountryProfile::demoEmail('operations'),
            'phone' => CountryProfile::samplePhone(3, $seedCountry),
            'role' => 'operations_manager',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // 2. Business Settings
        $settingsData = [
            'software_logo_name' => $brandName,
            'agency_name' => $brandName,
            'agency_tagline' => $brandTagline,
            'agency_phone' => CountryProfile::phone($seedCountry),
            'agency_email' => CountryProfile::brandEmail('info'),
            'agency_address' => CountryProfile::fullAddress($seedCountry),
            'agency_gstin' => CountryProfile::taxId($seedCountry),
            'invoice_prefix' => 'INV',
            'invoice_footer' => "Thank you for choosing {$brandName}. For billing inquiries, email " . CountryProfile::brandEmail('billing') . '.',
            'currency_symbol' => $curSym,
            'currency_code' => $curCode,
            'default_shift_hours' => '8',
            'overtime_multiplier' => '1.5',
            'pf_applicable' => '1',
            'esi_applicable' => '1',
        ];

        foreach ($settingsData as $k => $v) {
            Setting::set($k, $v, 'business');
        }

        // 3. Shifts
        $shiftMorn = Shift::create([
            'name' => 'Morning Shift',
            'code' => 'MORN',
            'start_time' => '06:00:00',
            'end_time' => '14:00:00',
            'duration_hours' => 8.00,
            'is_active' => true,
        ]);

        $shiftEven = Shift::create([
            'name' => 'Evening Shift',
            'code' => 'EVEN',
            'start_time' => '14:00:00',
            'end_time' => '22:00:00',
            'duration_hours' => 8.00,
            'is_active' => true,
        ]);

        $shiftNigh = Shift::create([
            'name' => 'Night Shift',
            'code' => 'NIGH',
            'start_time' => '22:00:00',
            'end_time' => '06:00:00',
            'duration_hours' => 8.00,
            'is_active' => true,
        ]);

        $shiftGen = Shift::create([
            'name' => 'General Day Shift',
            'code' => 'GEN',
            'start_time' => '09:00:00',
            'end_time' => '18:00:00',
            'duration_hours' => 9.00,
            'is_active' => true,
        ]);

        // 4. Clients
        $loc0 = CountryProfile::sampleLocation(0, $seedCountry);
        $loc1 = CountryProfile::sampleLocation(1, $seedCountry);
        $loc2 = CountryProfile::sampleLocation(2, $seedCountry);
        $loc3 = CountryProfile::sampleLocation(3, $seedCountry);

        $comp0 = CountryProfile::sampleCompany(0, $seedCountry);
        $comp1 = CountryProfile::sampleCompany(1, $seedCountry);
        $comp2 = CountryProfile::sampleCompany(2, $seedCountry);
        $comp3 = CountryProfile::sampleCompany(3, $seedCountry);

        $client1 = Client::create([
            'client_code' => 'CLI-001',
            'client_name' => $comp0,
            'company_name' => $comp0 . ' Holdings',
            'contact_person' => CountryProfile::samplePerson(4, $seedCountry) . ' (Facility Head)',
            'phone' => CountryProfile::samplePhone(4, $seedCountry),
            'email' => 'facilities@' . Str::slug($comp0) . '.example.com',
            'billing_address' => $loc0['full'],
            'gstin' => CountryProfile::sampleTaxId(0, $seedCountry),
            'state' => $loc0['state'] ?? CountryProfile::state($seedCountry),
            'pincode' => $loc0['postal_code'] ?? CountryProfile::postalCode($seedCountry),
            'contract_start_date' => Carbon::parse('2026-01-01'),
            'contract_end_date' => Carbon::parse('2026-12-31'),
            'contract_amount' => CountryProfile::scaledAmount(1250000.00, $seedCountry),
            'payment_terms' => 'Net 30',
            'status' => 'active',
            'notes' => 'Priority commercial infrastructure client. 24x7 gate security and baggage scanning required.',
        ]);

        $client2 = Client::create([
            'client_code' => 'CLI-002',
            'client_name' => $comp1,
            'company_name' => $comp1 . ' Residential Association',
            'contact_person' => CountryProfile::samplePerson(5, $seedCountry) . ' (President)',
            'phone' => CountryProfile::samplePhone(5, $seedCountry),
            'email' => 'management@' . Str::slug($comp1) . '.example.com',
            'billing_address' => $loc1['full'],
            'gstin' => CountryProfile::sampleTaxId(1, $seedCountry),
            'state' => $loc1['state'] ?? CountryProfile::state($seedCountry),
            'pincode' => $loc1['postal_code'] ?? CountryProfile::postalCode($seedCountry),
            'contract_start_date' => Carbon::parse('2026-04-01'),
            'contract_end_date' => Carbon::parse('2027-03-31'),
            'contract_amount' => CountryProfile::scaledAmount(720000.00, $seedCountry),
            'payment_terms' => 'Net 15',
            'status' => 'active',
            'notes' => 'Residential complex with 220 units. Visitor log and boom barrier management.',
        ]);

        $client3 = Client::create([
            'client_code' => 'CLI-003',
            'client_name' => $comp2,
            'company_name' => $comp2 . ' Logistics & Supply Chain',
            'contact_person' => CountryProfile::samplePerson(6, $seedCountry) . ' (Operations VP)',
            'phone' => CountryProfile::samplePhone(6, $seedCountry),
            'email' => 'security@' . Str::slug($comp2) . '.example.com',
            'billing_address' => $loc2['full'],
            'gstin' => CountryProfile::sampleTaxId(2, $seedCountry),
            'state' => $loc2['state'] ?? CountryProfile::state($seedCountry),
            'pincode' => $loc2['postal_code'] ?? CountryProfile::postalCode($seedCountry),
            'contract_start_date' => Carbon::parse('2026-02-15'),
            'contract_end_date' => Carbon::parse('2026-12-15'),
            'contract_amount' => CountryProfile::scaledAmount(980000.00, $seedCountry),
            'payment_terms' => 'Net 30',
            'status' => 'active',
            'notes' => 'High-value warehouse facility. Heavy vehicle gate passes and seal inspections.',
        ]);

        $client4 = Client::create([
            'client_code' => 'CLI-004',
            'client_name' => $comp3,
            'company_name' => $comp3 . ' Retail Ventures',
            'contact_person' => CountryProfile::samplePerson(7, $seedCountry) . ' (Mall Manager)',
            'phone' => CountryProfile::samplePhone(7, $seedCountry),
            'email' => 'admin@' . Str::slug($comp3) . '.example.com',
            'billing_address' => $loc3['full'],
            'gstin' => CountryProfile::sampleTaxId(3, $seedCountry),
            'state' => $loc3['state'] ?? CountryProfile::state($seedCountry),
            'pincode' => $loc3['postal_code'] ?? CountryProfile::postalCode($seedCountry),
            'contract_start_date' => Carbon::parse('2026-03-01'),
            'contract_end_date' => Carbon::parse('2027-02-28'),
            'contract_amount' => CountryProfile::scaledAmount(1440000.00, $seedCountry),
            'payment_terms' => 'Net 15',
            'status' => 'active',
            'notes' => 'Retail mall with cinema and food court. Metal detectors and emergency response drills.',
        ]);

        // 5. Sites
        $site1 = Site::create([
            'client_id' => $client1->id,
            'site_code' => 'STE-001',
            'site_name' => 'Tech Park Tower A & Gate 1',
            'site_type' => 'Office',
            'address' => $loc0['full'],
            'contact_person' => CountryProfile::samplePerson(8, $seedCountry) . ' (Facility Manager)',
            'contact_phone' => CountryProfile::samplePhone(8, $seedCountry),
            'required_guards' => 3,
            'supervisor_id' => $supervisor->id,
            'duty_instructions' => 'Mandatory RFID badge check at turnstiles. Strict vendor verification and vehicle pass scanning.',
            'shift_requirements' => '2 Morning, 2 Evening, 1 Night shift',
            'status' => 'active',
        ]);

        $site2 = Site::create([
            'client_id' => $client2->id,
            'site_code' => 'STE-002',
            'site_name' => 'Residency Main Gate & Clubhouse',
            'site_type' => 'Residential apartment',
            'address' => $loc1['full'],
            'contact_person' => CountryProfile::samplePerson(9, $seedCountry) . ' (Property Manager)',
            'contact_phone' => CountryProfile::samplePhone(9, $seedCountry),
            'required_guards' => 2,
            'supervisor_id' => $supervisor->id,
            'duty_instructions' => 'Maintain visitor register. Check delivery personnel OTP before granting entry.',
            'shift_requirements' => '1 Morning, 1 Evening, 1 Night shift',
            'status' => 'active',
        ]);

        $site3 = Site::create([
            'client_id' => $client3->id,
            'site_code' => 'STE-003',
            'site_name' => 'Logistics Depot Yard 3',
            'site_type' => 'Warehouse',
            'address' => $loc2['full'],
            'contact_person' => CountryProfile::samplePerson(10, $seedCountry) . ' (Depot Incharge)',
            'contact_phone' => CountryProfile::samplePhone(10, $seedCountry),
            'required_guards' => 3,
            'supervisor_id' => $supervisor->id,
            'duty_instructions' => 'Check container seal numbers against manifest. Night perimeter patrol every 45 mins.',
            'shift_requirements' => '1 General, 1 Evening, 2 Night shift',
            'status' => 'active',
        ]);

        $site4 = Site::create([
            'client_id' => $client4->id,
            'site_code' => 'STE-004',
            'site_name' => 'Commercial North Atrium & Parking Gate',
            'site_type' => 'Shopping mall',
            'address' => $loc3['full'],
            'contact_person' => CountryProfile::samplePerson(11, $seedCountry) . ' (Operations Head)',
            'contact_phone' => CountryProfile::samplePhone(11, $seedCountry),
            'required_guards' => 4,
            'supervisor_id' => $supervisor->id,
            'duty_instructions' => 'Door-frame metal detector monitoring. Crowd management near escalator and cinema exit.',
            'shift_requirements' => '2 Morning, 2 Evening, 1 Night shift',
            'status' => 'active',
        ]);

        // 6. Guards
        $guardSpecs = [
            ['code' => 'SEC-G-001', 'gender' => 'Male', 'dob' => '1989-05-14', 'desig' => 'Head Guard', 'qual' => 'High School Diploma', 'train' => 'Certified 160 hrs Security & Fire Fighting Training', 'exp' => '6 Years', 'blood' => 'B+', 'bank' => 'National Commercial Bank', 'basic' => 19500.00, 'allow' => 2500.00, 'ot' => 120.00, 'status' => 'active', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2024-03-01', 'notes' => 'Very reliable, disciplined. Holds valid basic fire fighting certification.'],
            ['code' => 'SEC-G-002', 'gender' => 'Male', 'dob' => '1994-08-22', 'desig' => 'Security Guard', 'qual' => 'Secondary School', 'train' => 'Standard Guard Induction & CCTV Basic Monitoring Course', 'exp' => '3 Years', 'blood' => 'O+', 'bank' => 'First City Bank', 'basic' => 16500.00, 'allow' => 1500.00, 'ot' => 100.00, 'status' => 'active', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2024-06-15', 'notes' => 'Good physical fitness and polite demeanor with residents.'],
            ['code' => 'SEC-G-003', 'gender' => 'Male', 'dob' => '1991-11-03', 'desig' => 'Armed Guard', 'qual' => 'High School + Tactical Cert', 'train' => 'Ex-Service Personnel (7 Years service), Valid Licensed Firearm Handler', 'exp' => '8 Years', 'blood' => 'A+', 'bank' => 'National Commercial Bank', 'basic' => 24000.00, 'allow' => 3000.00, 'ot' => 150.00, 'status' => 'active', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2024-08-01', 'notes' => 'Armed guard deployed at logistics warehouse hub. Equipment inspected quarterly.'],
            ['code' => 'SEC-G-004', 'gender' => 'Female', 'dob' => '1996-03-18', 'desig' => 'Lady Guard', 'qual' => 'Bachelor of Arts', 'train' => 'Female Screening, Customer Hospitality & Emergency First Aid certified', 'exp' => '2.5 Years', 'blood' => 'AB+', 'bank' => 'Metro Trust Bank', 'basic' => 17500.00, 'allow' => 1500.00, 'ot' => 110.00, 'status' => 'active', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2025-01-10', 'notes' => 'Stationed at commercial mall entry check point.'],
            ['code' => 'SEC-G-005', 'gender' => 'Male', 'dob' => '1992-07-29', 'desig' => 'Security Guard', 'qual' => 'Secondary School', 'train' => 'Industrial Security & Fire Fighting Drill passed', 'exp' => '4 Years', 'blood' => 'O-', 'bank' => 'National Commercial Bank', 'basic' => 16500.00, 'allow' => 1500.00, 'ot' => 100.00, 'status' => 'active', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2024-05-01', 'notes' => 'Punctual, steady night shift operator at Tech Park.'],
            ['code' => 'SEC-G-006', 'gender' => 'Male', 'dob' => '1995-12-11', 'desig' => 'Security Guard', 'qual' => 'High School Diploma', 'train' => 'Security operations course & Boom Barrier vehicle access management', 'exp' => '3 Years', 'blood' => 'B+', 'bank' => 'United Commerce Bank', 'basic' => 16500.00, 'allow' => 1500.00, 'ot' => 100.00, 'status' => 'active', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2024-09-01', 'notes' => 'Stationed at residential complex main gate.'],
            ['code' => 'SEC-G-007', 'gender' => 'Male', 'dob' => '1990-04-05', 'desig' => 'Security Guard', 'qual' => 'Secondary School', 'train' => 'Night patrol, perimeter inspection and emergency signaling', 'exp' => '4 Years', 'blood' => 'A+', 'bank' => 'Central Savings Bank', 'basic' => 16500.00, 'allow' => 1500.00, 'ot' => 100.00, 'status' => 'active', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2024-10-15', 'notes' => 'Strong vigilance during night shifts at logistics depot.'],
            ['code' => 'SEC-G-008', 'gender' => 'Male', 'dob' => '1997-09-17', 'desig' => 'Security Guard', 'qual' => 'High School Diploma', 'train' => 'Mall security protocol & parking ticketing systems', 'exp' => '1.5 Years', 'blood' => 'O+', 'bank' => 'National Commercial Bank', 'basic' => 16500.00, 'allow' => 1500.00, 'ot' => 100.00, 'status' => 'active', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2025-02-01', 'notes' => 'Active at commercial mall parking entry.'],
            ['code' => 'SEC-G-009', 'gender' => 'Male', 'dob' => '1993-02-14', 'desig' => 'Security Guard', 'qual' => 'Secondary School', 'train' => 'Physical drill and emergency evacuation training', 'exp' => '3.5 Years', 'blood' => 'B+', 'bank' => 'Regional Trust Bank', 'basic' => 16500.00, 'allow' => 1500.00, 'ot' => 100.00, 'status' => 'active', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2024-11-01', 'notes' => 'Available for rotation and replacement duties.'],
            ['code' => 'SEC-G-010', 'gender' => 'Male', 'dob' => '1991-06-25', 'desig' => 'Security Guard', 'qual' => 'Secondary School', 'train' => 'Industrial security basics', 'exp' => '2 Years', 'blood' => 'AB-', 'bank' => 'National Commercial Bank', 'basic' => 16000.00, 'allow' => 1000.00, 'ot' => 100.00, 'status' => 'active', 'pv' => 'pending', 'emp' => 'contract', 'join' => '2025-05-10', 'notes' => 'Currently available in reserve pool.'],
            ['code' => 'SEC-G-011', 'gender' => 'Male', 'dob' => '1987-10-10', 'desig' => 'Field Officer', 'qual' => 'Bachelor of Science', 'train' => 'Supervisor & Security Audit Certified', 'exp' => '9 Years', 'blood' => 'O+', 'bank' => 'Metro Trust Bank', 'basic' => 28000.00, 'allow' => 4500.00, 'ot' => 160.00, 'status' => 'active', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2023-01-15', 'notes' => 'Field Officer conducting random spot-checks and night supervision.'],
            ['code' => 'SEC-G-012', 'gender' => 'Male', 'dob' => '1995-01-08', 'desig' => 'Security Guard', 'qual' => 'Secondary School', 'train' => 'Certified security guard', 'exp' => '2 Years', 'blood' => 'A+', 'bank' => 'National Commercial Bank', 'basic' => 16500.00, 'allow' => 1500.00, 'ot' => 100.00, 'status' => 'resigned', 'pv' => 'verified', 'emp' => 'full_time', 'join' => '2024-04-10', 'notes' => 'Resigned on personal grounds in October 2026.'],
        ];

        $createdGuards = [];
        foreach ($guardSpecs as $idx => $spec) {
            $personName = CountryProfile::samplePerson($idx + 4, $seedCountry);
            $gLoc = CountryProfile::sampleLocation($idx, $seedCountry);
            $slug = Str::slug($personName, '.');

            $guard = Guard::create([
                'guard_code' => $spec['code'],
                'full_name' => $personName,
                'father_name' => CountryProfile::samplePerson($idx + 1, $seedCountry),
                'dob' => $spec['dob'],
                'gender' => $spec['gender'],
                'phone' => CountryProfile::samplePhone($idx + 2, $seedCountry),
                'alternate_phone' => ($idx % 3 === 0) ? CountryProfile::samplePhone($idx + 5, $seedCountry) : null,
                'email' => "{$slug}.{$idx}@example.com",
                'permanent_address' => $gLoc['full'],
                'current_address' => $gLoc['full'],
                'emergency_contact_name' => CountryProfile::samplePerson($idx + 2, $seedCountry) . ' (Family)',
                'emergency_contact_phone' => CountryProfile::samplePhone($idx + 6, $seedCountry),
                'aadhaar_reference' => str_pad((string) (784512980000 + $idx * 1111), 12, '0', STR_PAD_LEFT),
                'pan_number' => CountryProfile::sampleTaxId($idx, $seedCountry),
                'police_verification_status' => $spec['pv'],
                'police_verification_ref' => sprintf('PV/2025/%04d', 890 + $idx),
                'background_verification_status' => 'verified',
                'joining_date' => $spec['join'],
                'employment_type' => $spec['emp'],
                'designation' => $spec['desig'],
                'qualification' => $spec['qual'],
                'training_details' => $spec['train'],
                'experience_years' => $spec['exp'],
                'blood_group' => $spec['blood'],
                'bank_name' => $spec['bank'],
                'account_holder_name' => $personName,
                'account_number' => (string) (30987650000 + $idx * 12345),
                'ifsc_code' => sprintf('BANK000%04d', 1200 + $idx),
                'salary_type' => 'monthly',
                'basic_salary' => CountryProfile::scaledAmount($spec['basic'], $seedCountry),
                'allowances' => CountryProfile::scaledAmount($spec['allow'], $seedCountry),
                'overtime_rate' => CountryProfile::scaledAmount($spec['ot'], $seedCountry),
                'status' => $spec['status'],
                'notes' => $spec['notes'],
            ]);

            $createdGuards[$guard->guard_code] = $guard;

            GuardDocument::create([
                'guard_id' => $guard->id,
                'document_type' => 'aadhaar',
                'document_title' => 'National ID Copy',
                'document_number' => $guard->masked_aadhaar,
                'file_path' => 'documents/sample_id.pdf',
            ]);

            GuardDocument::create([
                'guard_id' => $guard->id,
                'document_type' => 'police_verification',
                'document_title' => 'Police Clearance Certificate',
                'document_number' => $guard->police_verification_ref,
                'file_path' => 'documents/sample_police_verification.pdf',
                'expiry_date' => Carbon::now()->addYear(),
            ]);
        }

        // 7. Deployments
        $dep1 = Deployment::create([
            'guard_id' => $createdGuards['SEC-G-001']->id,
            'site_id' => $site1->id,
            'shift_id' => $shiftMorn->id,
            'designation' => 'Head Guard',
            'start_date' => Carbon::parse('2026-06-01'),
            'duty_instructions' => 'Oversee turnstiles and visitor logging',
            'status' => 'active',
        ]);

        Deployment::create([
            'guard_id' => $createdGuards['SEC-G-005']->id,
            'site_id' => $site1->id,
            'shift_id' => $shiftNigh->id,
            'designation' => 'Security Guard',
            'start_date' => Carbon::parse('2026-07-01'),
            'duty_instructions' => 'Night shift surveillance and server room checks',
            'status' => 'active',
        ]);

        Deployment::create([
            'guard_id' => $createdGuards['SEC-G-002']->id,
            'site_id' => $site2->id,
            'shift_id' => $shiftMorn->id,
            'designation' => 'Security Guard',
            'start_date' => Carbon::parse('2026-06-15'),
            'duty_instructions' => 'Main gate entry log and delivery vehicle checks',
            'status' => 'active',
        ]);

        Deployment::create([
            'guard_id' => $createdGuards['SEC-G-006']->id,
            'site_id' => $site2->id,
            'shift_id' => $shiftEven->id,
            'designation' => 'Security Guard',
            'start_date' => Carbon::parse('2026-07-15'),
            'duty_instructions' => 'Evening boom barrier operation & parking checks',
            'status' => 'active',
        ]);

        Deployment::create([
            'guard_id' => $createdGuards['SEC-G-003']->id,
            'site_id' => $site3->id,
            'shift_id' => $shiftGen->id,
            'designation' => 'Armed Guard',
            'start_date' => Carbon::parse('2026-08-01'),
            'duty_instructions' => 'Armed security at cash desk & high-value electronics bay',
            'status' => 'active',
        ]);

        Deployment::create([
            'guard_id' => $createdGuards['SEC-G-007']->id,
            'site_id' => $site3->id,
            'shift_id' => $shiftNigh->id,
            'designation' => 'Security Guard',
            'start_date' => Carbon::parse('2026-08-01'),
            'duty_instructions' => 'Perimeter fence checks and outbound truck pass verification',
            'status' => 'active',
        ]);

        Deployment::create([
            'guard_id' => $createdGuards['SEC-G-004']->id,
            'site_id' => $site4->id,
            'shift_id' => $shiftMorn->id,
            'designation' => 'Lady Guard',
            'start_date' => Carbon::parse('2026-08-10'),
            'duty_instructions' => 'North atrium screening & customer assistance',
            'status' => 'active',
        ]);

        Deployment::create([
            'guard_id' => $createdGuards['SEC-G-008']->id,
            'site_id' => $site4->id,
            'shift_id' => $shiftEven->id,
            'designation' => 'Security Guard',
            'start_date' => Carbon::parse('2026-08-10'),
            'duty_instructions' => 'Basement parking entry and traffic flow control',
            'status' => 'active',
        ]);

        // 8. Duty Roster for Today
        $rosterPairs = [
            [$site1->id, $createdGuards['SEC-G-001']->id, $shiftMorn->id],
            [$site1->id, $createdGuards['SEC-G-005']->id, $shiftNigh->id],
            [$site2->id, $createdGuards['SEC-G-002']->id, $shiftMorn->id],
            [$site2->id, $createdGuards['SEC-G-006']->id, $shiftEven->id],
            [$site3->id, $createdGuards['SEC-G-003']->id, $shiftGen->id],
            [$site3->id, $createdGuards['SEC-G-007']->id, $shiftNigh->id],
            [$site4->id, $createdGuards['SEC-G-004']->id, $shiftMorn->id],
            [$site4->id, $createdGuards['SEC-G-008']->id, $shiftEven->id],
        ];

        foreach ($rosterPairs as $pair) {
            DutyRoster::create([
                'site_id' => $pair[0],
                'guard_id' => $pair[1],
                'shift_id' => $pair[2],
                'roster_date' => $today->toDateString(),
                'status' => 'completed',
            ]);
        }

        // 9. Attendance
        for ($d = 6; $d >= 0; $d--) {
            $date = $today->copy()->subDays($d);
            foreach ($rosterPairs as $pair) {
                $status = 'present';
                $overtime = 0.00;
                $late = 0;

                if ($d === 1 && $pair[1] === $createdGuards['SEC-G-005']->id) {
                    $status = 'overtime';
                    $overtime = 2.00;
                } elseif ($d === 2 && $pair[1] === $createdGuards['SEC-G-008']->id) {
                    $late = 15;
                }

                $att = Attendance::create([
                    'guard_id' => $pair[1],
                    'site_id' => $pair[0],
                    'shift_id' => $pair[2],
                    'attendance_date' => $date->toDateString(),
                    'status' => $status,
                    'check_in_time' => '05:55:00',
                    'check_out_time' => '14:05:00',
                    'late_minutes' => $late,
                    'overtime_hours' => $overtime,
                    'verified_by_id' => $supervisor->id,
                    'remarks' => $d === 0 ? 'Today verified on duty' : 'Regular duty completed',
                    'latitude' => 12.9715987,
                    'longitude' => 77.5945627,
                ]);

                if ($late > 0) {
                    AttendanceAudit::create([
                        'attendance_id' => $att->id,
                        'changed_by_id' => $supervisor->id,
                        'old_status' => 'absent',
                        'new_status' => 'present',
                        'reason' => 'Guard arrived 15 mins late due to public transport delay and was permitted with late mark.',
                        'created_at' => now(),
                    ]);
                }
            }
        }

        Attendance::create([
            'guard_id' => $createdGuards['SEC-G-009']->id,
            'attendance_date' => $today->toDateString(),
            'status' => 'leave',
            'remarks' => 'Approved casual leave',
        ]);

        Attendance::create([
            'guard_id' => $createdGuards['SEC-G-010']->id,
            'attendance_date' => $today->toDateString(),
            'status' => 'absent',
            'remarks' => 'Uninformed absence',
        ]);

        // 10. Leaves
        Leave::create([
            'guard_id' => $createdGuards['SEC-G-009']->id,
            'leave_type' => 'casual',
            'start_date' => $today->copy()->subDay()->toDateString(),
            'end_date' => $today->copy()->addDay()->toDateString(),
            'days_count' => 3,
            'reason' => 'Family ceremony',
            'status' => 'approved',
            'approved_by_id' => $hr->id,
        ]);

        Leave::create([
            'guard_id' => $createdGuards['SEC-G-002']->id,
            'leave_type' => 'sick',
            'start_date' => $today->copy()->addDays(5)->toDateString(),
            'end_date' => $today->copy()->addDays(7)->toDateString(),
            'days_count' => 3,
            'reason' => 'Scheduled eye medical checkup and rest',
            'status' => 'pending',
        ]);

        // 11. Salary Advances
        $advAmt1 = CountryProfile::scaledAmount(5000.00, $seedCountry);
        $advRec1 = CountryProfile::scaledAmount(2500.00, $seedCountry);
        SalaryAdvance::create([
            'guard_id' => $createdGuards['SEC-G-001']->id,
            'advance_code' => 'ADV-2026-001',
            'amount' => $advAmt1,
            'request_date' => $today->copy()->subDays(20)->toDateString(),
            'status' => 'approved',
            'approved_by_id' => $admin->id,
            'recovered_amount' => $advRec1,
            'reason' => 'Children school admission fee',
        ]);

        SalaryAdvance::create([
            'guard_id' => $createdGuards['SEC-G-006']->id,
            'advance_code' => 'ADV-2026-002',
            'amount' => CountryProfile::scaledAmount(3000.00, $seedCountry),
            'request_date' => $today->copy()->subDays(5)->toDateString(),
            'status' => 'pending',
            'recovered_amount' => 0.00,
            'reason' => 'Emergency vehicle repair',
        ]);

        // 12. Payroll for previous month (October 2026)
        $prevMonth = 10;
        $prevYear = 2026;
        $activeGuardsList = [
            $createdGuards['SEC-G-001'],
            $createdGuards['SEC-G-002'],
            $createdGuards['SEC-G-003'],
            $createdGuards['SEC-G-004'],
            $createdGuards['SEC-G-005'],
            $createdGuards['SEC-G-006'],
            $createdGuards['SEC-G-007'],
            $createdGuards['SEC-G-008'],
        ];

        foreach ($activeGuardsList as $idx => $g) {
            $workingDays = 31;
            $present = 30.0;
            $overtimeHrs = ($idx === 0) ? 6.00 : 0.00;
            $overtimeRate = (float) $g->overtime_rate;
            $overtimeAmt = round($overtimeHrs * $overtimeRate, 2);
            $advanceDed = ($g->guard_code === 'SEC-G-001') ? $advRec1 : 0.00;
            $gross = round((float) $g->basic_salary + (float) $g->allowances + $overtimeAmt, 2);
            $net = round($gross - $advanceDed, 2);

            Payroll::create([
                'payroll_code' => sprintf('PAY-%04d%02d-%03d', $prevYear, $prevMonth, $idx + 1),
                'guard_id' => $g->id,
                'month' => $prevMonth,
                'year' => $prevYear,
                'salary_type' => 'monthly',
                'basic_salary' => $g->basic_salary,
                'allowances' => $g->allowances,
                'overtime_hours' => $overtimeHrs,
                'overtime_rate' => $overtimeRate,
                'overtime_amount' => $overtimeAmt,
                'total_working_days' => $workingDays,
                'present_days' => $present,
                'leave_deductions' => 0.00,
                'advance_deductions' => $advanceDed,
                'other_deductions' => 0.00,
                'gross_salary' => $gross,
                'net_salary' => $net,
                'status' => 'paid',
                'payment_date' => Carbon::parse('2026-11-05'),
                'payment_mode' => 'bank_transfer',
                'payment_reference' => 'TXN' . rand(10000000, 99999999),
                'notes' => 'Disbursed via bank transfer on 5th Nov',
                'generated_by_id' => $accountant->id,
            ]);
        }

        // Pending payroll draft for current month (November 2026)
        $g1 = $createdGuards['SEC-G-001'];
        $g1OtAmt = round(4.00 * (float) $g1->overtime_rate, 2);
        $g1Gross = round((float) $g1->basic_salary + (float) $g1->allowances + $g1OtAmt, 2);
        Payroll::create([
            'payroll_code' => 'PAY-202611-001',
            'guard_id' => $g1->id,
            'month' => 11,
            'year' => 2026,
            'salary_type' => 'monthly',
            'basic_salary' => $g1->basic_salary,
            'allowances' => $g1->allowances,
            'overtime_hours' => 4.00,
            'overtime_rate' => $g1->overtime_rate,
            'overtime_amount' => $g1OtAmt,
            'total_working_days' => 30,
            'present_days' => 24.0,
            'leave_deductions' => 0.00,
            'advance_deductions' => $advRec1,
            'other_deductions' => 0.00,
            'gross_salary' => $g1Gross,
            'net_salary' => round($g1Gross - $advRec1, 2),
            'status' => 'pending',
            'notes' => 'Calculation based on attendance till 24th Nov',
            'generated_by_id' => $accountant->id,
        ]);

        // 13. Invoices & Billing
        $makeInvoice = function (array $cfg) use ($taxRate) {
            $subtotal = round(($cfg['guards'] * $cfg['rate']) + $cfg['add'] - $cfg['disc'], 2);
            $taxTotal = round(($subtotal * $taxRate) / 100, 2);
            $halfTax = round($taxTotal / 2, 2);
            $total = round($subtotal + $taxTotal, 2);
            $paid = $cfg['paid'] === 'full' ? $total : $cfg['paid'];
            $balance = max(0, round($total - $paid, 2));

            return Invoice::create([
                'invoice_number' => $cfg['number'],
                'client_id' => $cfg['client']->id,
                'site_id' => $cfg['site']->id,
                'billing_period' => $cfg['period'],
                'issue_date' => Carbon::parse($cfg['issue']),
                'due_date' => Carbon::parse($cfg['due']),
                'guard_count' => $cfg['guards'],
                'rate_per_guard' => $cfg['rate'],
                'subtotal' => $subtotal,
                'additional_charges' => $cfg['add'],
                'additional_charges_desc' => $cfg['add_desc'] ?? null,
                'discount_amount' => $cfg['disc'],
                'gst_rate' => $taxRate,
                'cgst_amount' => $halfTax,
                'sgst_amount' => $taxTotal - $halfTax,
                'igst_amount' => 0.00,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'balance_amount' => $balance,
                'status' => $cfg['status'],
                'notes' => $cfg['notes'],
            ]);
        };

        $inv1 = $makeInvoice([
            'number' => 'INV-2026-101',
            'client' => $client1,
            'site' => $site1,
            'period' => 'October 2026',
            'issue' => '2026-11-01',
            'due' => '2026-11-30',
            'guards' => 3,
            'rate' => CountryProfile::scaledAmount(26000.00, $seedCountry),
            'add' => CountryProfile::scaledAmount(2000.00, $seedCountry),
            'add_desc' => 'Baggage scanner operator premium',
            'disc' => 0.00,
            'paid' => 'full',
            'status' => 'paid',
            'notes' => 'Payment received via bank transfer on 10th Nov.',
        ]);

        InvoicePayment::create([
            'invoice_id' => $inv1->id,
            'payment_receipt_number' => 'REC-2026-001',
            'payment_date' => Carbon::parse('2026-11-10'),
            'amount' => $inv1->total_amount,
            'payment_mode' => 'bank_transfer',
            'transaction_reference' => 'WIRE-9812401',
            'notes' => 'Full payment against INV-2026-101',
            'recorded_by_id' => $accountant->id,
        ]);

        $partPaid = CountryProfile::scaledAmount(30000.00, $seedCountry);
        $inv2 = $makeInvoice([
            'number' => 'INV-2026-102',
            'client' => $client2,
            'site' => $site2,
            'period' => 'October 2026',
            'issue' => '2026-11-01',
            'due' => '2026-11-15',
            'guards' => 2,
            'rate' => CountryProfile::scaledAmount(24000.00, $seedCountry),
            'add' => 0.00,
            'disc' => CountryProfile::scaledAmount(1000.00, $seedCountry),
            'paid' => $partPaid,
            'status' => 'partially_paid',
            'notes' => 'Part payment of ' . CountryProfile::formatMoney($partPaid, 2, $seedCountry) . ' received. Balance expected by end of month.',
        ]);

        InvoicePayment::create([
            'invoice_id' => $inv2->id,
            'payment_receipt_number' => 'REC-2026-002',
            'payment_date' => Carbon::parse('2026-11-12'),
            'amount' => $partPaid,
            'payment_mode' => 'cheque',
            'transaction_reference' => 'CHQ-890112',
            'notes' => 'Part payment cheque cleared',
            'recorded_by_id' => $accountant->id,
        ]);

        $makeInvoice([
            'number' => 'INV-2026-103',
            'client' => $client3,
            'site' => $site3,
            'period' => 'October 2026',
            'issue' => '2026-11-05',
            'due' => '2026-12-05',
            'guards' => 3,
            'rate' => CountryProfile::scaledAmount(27000.00, $seedCountry),
            'add' => CountryProfile::scaledAmount(3000.00, $seedCountry),
            'add_desc' => 'Armed guard equipment & patrol charge',
            'disc' => 0.00,
            'paid' => 0.00,
            'status' => 'sent',
            'notes' => 'Invoice dispatched. Due on 5th Dec.',
        ]);

        $makeInvoice([
            'number' => 'INV-2026-094',
            'client' => $client4,
            'site' => $site4,
            'period' => 'September 2026',
            'issue' => '2026-10-01',
            'due' => '2026-10-25',
            'guards' => 4,
            'rate' => CountryProfile::scaledAmount(25000.00, $seedCountry),
            'add' => 0.00,
            'disc' => 0.00,
            'paid' => 0.00,
            'status' => 'overdue',
            'notes' => 'Payment overdue by 30 days. Reminder notice sent to management.',
        ]);

        // 14. Equipment & Uniform Inventory
        $itemsData = [
            ['item_code' => 'EQP-UNI-001', 'name' => 'Agency Uniform Set (Shirt + Trouser + Beret)', 'category' => 'uniform', 'total_quantity' => 50, 'available_quantity' => 28, 'unit_cost' => CountryProfile::scaledAmount(1250.00, $seedCountry)],
            ['item_code' => 'EQP-SHO-001', 'name' => 'Steel-Toe Tactical Security Boots', 'category' => 'shoes', 'total_quantity' => 40, 'available_quantity' => 20, 'unit_cost' => CountryProfile::scaledAmount(950.00, $seedCountry)],
            ['item_code' => 'EQP-TOR-001', 'name' => 'High-Power Rechargeable LED Search Torch', 'category' => 'torch', 'total_quantity' => 25, 'available_quantity' => 14, 'unit_cost' => CountryProfile::scaledAmount(650.00, $seedCountry)],
            ['item_code' => 'EQP-BAT-001', 'name' => 'Polycarbonate Security Baton (1 meter)', 'category' => 'baton', 'total_quantity' => 35, 'available_quantity' => 22, 'unit_cost' => CountryProfile::scaledAmount(320.00, $seedCountry)],
            ['item_code' => 'EQP-WKI-001', 'name' => 'Two-Way VHF Walkie-Talkie Set', 'category' => 'communication', 'total_quantity' => 15, 'available_quantity' => 7, 'unit_cost' => CountryProfile::scaledAmount(3800.00, $seedCountry)],
            ['item_code' => 'EQP-RNC-001', 'name' => 'Heavy-Duty Fluorescent Raincoat', 'category' => 'raincoat', 'total_quantity' => 30, 'available_quantity' => 18, 'unit_cost' => CountryProfile::scaledAmount(580.00, $seedCountry)],
            ['item_code' => 'EQP-SAF-001', 'name' => 'Reflective Night Patrol Safety Jacket', 'category' => 'safety_gear', 'total_quantity' => 40, 'available_quantity' => 24, 'unit_cost' => CountryProfile::scaledAmount(280.00, $seedCountry)],
            ['item_code' => 'EQP-IDC-001', 'name' => 'RFID Lanyard ID Badge Card', 'category' => 'id_card', 'total_quantity' => 100, 'available_quantity' => 65, 'unit_cost' => CountryProfile::scaledAmount(85.00, $seedCountry)],
        ];

        $createdEquipment = [];
        foreach ($itemsData as $eq) {
            $createdEquipment[$eq['item_code']] = EquipmentItem::create($eq);
        }

        EquipmentAssignment::create([
            'equipment_item_id' => $createdEquipment['EQP-UNI-001']->id,
            'guard_id' => $createdGuards['SEC-G-001']->id,
            'quantity' => 2,
            'issue_date' => Carbon::parse('2026-06-01'),
            'condition_on_issue' => 'Brand New',
            'status' => 'issued',
            'notes' => 'Issued 2 sets of uniform with cap and shoulder badges',
        ]);

        EquipmentAssignment::create([
            'equipment_item_id' => $createdEquipment['EQP-TOR-001']->id,
            'guard_id' => $createdGuards['SEC-G-005']->id,
            'quantity' => 1,
            'issue_date' => Carbon::parse('2026-07-01'),
            'condition_on_issue' => 'Good',
            'status' => 'issued',
            'notes' => 'For night surveillance at Tech Park',
        ]);

        EquipmentAssignment::create([
            'equipment_item_id' => $createdEquipment['EQP-WKI-001']->id,
            'guard_id' => $createdGuards['SEC-G-003']->id,
            'quantity' => 1,
            'issue_date' => Carbon::parse('2026-08-01'),
            'condition_on_issue' => 'New',
            'status' => 'issued',
            'notes' => 'Walkie-Talkie Channel 4 assigned',
        ]);

        // 15. Incidents
        $g4 = $createdGuards['SEC-G-004'];
        $g2 = $createdGuards['SEC-G-002'];
        $g7 = $createdGuards['SEC-G-007'];
        $g3 = $createdGuards['SEC-G-003'];

        Incident::create([
            'incident_code' => 'INC-2026-001',
            'client_id' => $client4->id,
            'site_id' => $site4->id,
            'incident_datetime' => Carbon::parse('2026-11-18 17:35:00'),
            'reported_by' => "{$g4->full_name} (Lady Guard)",
            'category' => 'theft',
            'description' => 'A shopper left a handbag containing cash and mobile at 2nd floor seating area. Recovered by guard on duty and secured in mall control room.',
            'action_taken' => "Verified customer ID and handed over bag intact in presence of {$client4->contact_person}.",
            'involved_guards' => "SEC-G-004 ({$g4->full_name})",
            'resolution_status' => 'resolved',
            'confidential' => false,
            'resolved_at' => Carbon::parse('2026-11-18 19:15:00'),
        ]);

        Incident::create([
            'incident_code' => 'INC-2026-002',
            'client_id' => $client2->id,
            'site_id' => $site2->id,
            'incident_datetime' => Carbon::parse('2026-11-20 21:10:00'),
            'reported_by' => $g2->full_name,
            'category' => 'visitor_dispute',
            'description' => 'An aggressive visitor refused to provide phone number and vehicle registration at the residential boom barrier and argued with gate guard.',
            'action_taken' => "Supervisor {$supervisor->name} reached gate, contacted resident Unit 402, verified guest and pacified situation.",
            'involved_guards' => "SEC-G-002 ({$g2->full_name})",
            'resolution_status' => 'closed',
            'confidential' => false,
            'resolved_at' => Carbon::parse('2026-11-20 21:40:00'),
        ]);

        Incident::create([
            'incident_code' => 'INC-2026-003',
            'client_id' => $client3->id,
            'site_id' => $site3->id,
            'incident_datetime' => Carbon::parse('2026-11-23 02:40:00'),
            'reported_by' => $g7->full_name,
            'category' => 'unauthorized_entry',
            'description' => 'Two unidentified individuals attempted to cut perimeter fence wire near north-west corner of logistics warehouse yard.',
            'action_taken' => "Guard {$g7->full_name} flashed searchlight, raised siren alarm and alerted armed guard {$g3->full_name}. Intruders fled and local police were notified.",
            'involved_guards' => "SEC-G-007 ({$g7->full_name}), SEC-G-003 ({$g3->full_name})",
            'resolution_status' => 'investigating',
            'confidential' => true,
        ]);

        // 16. Expenses
        Expense::create([
            'expense_code' => 'EXP-2026-081',
            'expense_date' => Carbon::parse('2026-11-04'),
            'category' => 'uniform_expenses',
            'amount' => CountryProfile::scaledAmount(18500.00, $seedCountry),
            'payment_mode' => 'bank_transfer',
            'payee' => 'National Garments & Uniform Makers',
            'reference_number' => 'TXN/98124401',
            'description' => 'Procurement of 15 sets of winter jackets and dark blue trousers for guards',
            'created_by_id' => $accountant->id,
        ]);

        Expense::create([
            'expense_code' => 'EXP-2026-082',
            'expense_date' => Carbon::parse('2026-11-08'),
            'category' => 'equipment_expenses',
            'amount' => CountryProfile::scaledAmount(6400.00, $seedCountry),
            'payment_mode' => 'cash',
            'payee' => 'Pioneer Electronics Supply',
            'reference_number' => 'CASH-REC-1102',
            'description' => 'Purchase of rechargeable lithium batteries and chargers for night torches',
            'created_by_id' => $accountant->id,
        ]);

        Expense::create([
            'expense_code' => 'EXP-2026-083',
            'expense_date' => Carbon::parse('2026-11-15'),
            'category' => 'transportation',
            'amount' => CountryProfile::scaledAmount(4500.00, $seedCountry),
            'payment_mode' => 'upi',
            'payee' => 'Metro Fuel Station',
            'reference_number' => 'PAY/12093488',
            'description' => 'Fuel reimbursement for site supervisor patrol inspection rounds',
            'created_by_id' => $operations->id,
        ]);

        Expense::create([
            'expense_code' => 'EXP-2026-084',
            'expense_date' => Carbon::parse('2026-11-01'),
            'category' => 'office_rent',
            'amount' => CountryProfile::scaledAmount(35000.00, $seedCountry),
            'payment_mode' => 'bank_transfer',
            'payee' => CountryProfile::samplePerson(0, $seedCountry) . ' (Property Landlord)',
            'reference_number' => 'RENT-NOV26',
            'description' => 'Agency central office rent for head office premises for Nov 2026',
            'created_by_id' => $accountant->id,
        ]);

        Expense::create([
            'expense_code' => 'EXP-2026-085',
            'expense_date' => Carbon::parse('2026-11-12'),
            'category' => 'electricity',
            'amount' => CountryProfile::scaledAmount(5200.00, $seedCountry),
            'payment_mode' => 'bank_transfer',
            'payee' => 'City Power & Utilities Corp.',
            'reference_number' => 'UTIL-CONS-99120',
            'description' => 'Electricity bill payment for head office',
            'created_by_id' => $accountant->id,
        ]);

        // 17. Audit Logs
        AuditLog::log('system_initialized', 'system', null, 'System database seeded with demo data and business settings.');
        AuditLog::log('created', 'clients', $client1->id, "Created client {$client1->client_name}.");
        AuditLog::log('created', 'deployments', $dep1->id, "Deployed guard {$g1->full_name} to {$site1->site_name}.");
    }
}
