<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Diagnosis;
use App\Models\Immunization;
use App\Models\MaternalRecord;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\SmsLog;
use App\Models\VitalSign;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    /**
     * Realistic Filipino first names for demo data.
     */
    private array $maleFirstNames = [
        'Juan', 'Jose', 'Mark', 'John', 'James', 'Angelo', 'Carlo', 'Miguel',
        'Rafael', 'Gabriel', 'Andrei', 'Jayson', 'Kevin', 'Ryan', 'Daniel',
        'Christian', 'Patrick', 'Francis', 'Rico', 'Arnel', 'Rodel', 'Renato',
        'Eduardo', 'Roberto', 'Antonio', 'Federico', 'Ernesto', 'Rodrigo',
        'Alejandro', 'Enrique',
    ];

    private array $femaleFirstNames = [
        'Maria', 'Ana', 'Rose', 'Grace', 'Joy', 'Michelle', 'Jessica', 'Angela',
        'Camille', 'Nicole', 'Princess', 'Jasmine', 'Lovely', 'Cherry', 'Angelica',
        'Maricel', 'Rowena', 'Lorna', 'Rosalie', 'Cristina', 'Fe', 'Luz',
        'Corazon', 'Remedios', 'Estrella', 'Divina', 'Natividad', 'Erlinda',
        'Gloria', 'Teresa',
    ];

    private array $lastNames = [
        'Dela Cruz', 'Santos', 'Reyes', 'Cruz', 'Bautista', 'Ocampo', 'Garcia',
        'Mendoza', 'Torres', 'Villanueva', 'Gonzales', 'Fernando', 'Lopez',
        'Pascual', 'Ramos', 'Aquino', 'Castro', 'Rivera', 'Mercado', 'Flores',
        'Navarro', 'Domingo', 'Salvador', 'Rodriguez', 'Martinez', 'Santiago',
        'Hernandez', 'Alvarez', 'Diaz', 'Morales', 'Soriano', 'Manalo',
        'Tan', 'Lim', 'Chua', 'Sy', 'Ong', 'Co', 'Go', 'Yu',
    ];

    private array $middleNames = [
        'Aquino', 'Bautista', 'Cruz', 'Dizon', 'Enriquez', 'Fernandez',
        'Gutierrez', 'Hernandez', 'Ignacio', 'Jimenez', 'Kapunan', 'Lacsamana',
        'Magbanua', 'Nakpil', 'Oblea', 'Pangilinan', 'Quiambao', 'Rosario',
        'Salazar', 'Tolentino', 'Uy', 'Valdez', 'Yap', 'Zamora',
    ];

    private array $barangays = [
        'San Isidro', 'San Jose', 'San Antonio', 'San Roque', 'San Miguel',
        'San Juan', 'Poblacion', 'Bagumbayan', 'Maligaya', 'Mabini',
        'Rizal', 'Sampaguita', 'Narra', 'Mahogany', 'Acacia',
    ];

    private array $streetNames = [
        'Rizal', 'Mabini', 'Bonifacio', 'Aguinaldo', 'Quezon', 'Luna',
        'Del Pilar', 'Burgos', 'Jacinto', 'Silang', 'Plaridel', 'Jaena',
    ];

    /**
     * Common diagnoses in Philippine barangay health centers with ICD-10 codes.
     */
    private array $diagnoses = [
        ['code' => 'J06.9', 'name' => 'Acute upper respiratory infection, unspecified', 'desc' => 'Patient presents with cough, colds, and mild fever.'],
        ['code' => 'A09',   'name' => 'Infectious gastroenteritis and colitis, unspecified', 'desc' => 'Diarrhea with abdominal cramping, possible dehydration.'],
        ['code' => 'I10',   'name' => 'Essential (primary) hypertension', 'desc' => 'Elevated blood pressure on repeated measurements.'],
        ['code' => 'E11',   'name' => 'Type 2 diabetes mellitus', 'desc' => 'Elevated fasting blood glucose, polyuria, polydipsia noted.'],
        ['code' => 'J45',   'name' => 'Asthma', 'desc' => 'Recurrent episodes of wheezing and dyspnea.'],
        ['code' => 'K29',   'name' => 'Gastritis and duodenitis', 'desc' => 'Epigastric pain, nausea, and bloating after meals.'],
        ['code' => 'N39.0', 'name' => 'Urinary tract infection, site not specified', 'desc' => 'Dysuria, urinary frequency, and suprapubic tenderness.'],
        ['code' => 'J18.9', 'name' => 'Pneumonia, unspecified organism', 'desc' => 'Productive cough, fever, and crackles on auscultation.'],
        ['code' => 'B82.9', 'name' => 'Intestinal parasitism, unspecified', 'desc' => 'Abdominal pain, poor appetite, possible helminthic infection.'],
        ['code' => 'L30.9', 'name' => 'Dermatitis, unspecified', 'desc' => 'Pruritic skin rash on affected areas.'],
        ['code' => 'M54.5', 'name' => 'Low back pain', 'desc' => 'Chronic lower back pain aggravated by physical activity.'],
        ['code' => 'R50.9', 'name' => 'Fever, unspecified', 'desc' => 'Undifferentiated febrile illness, requires monitoring.'],
        ['code' => 'K04.7', 'name' => 'Periapical abscess without sinus', 'desc' => 'Dental abscess with localized pain and swelling.'],
        ['code' => 'H10.9', 'name' => 'Conjunctivitis, unspecified', 'desc' => 'Red eye with mucopurulent discharge.'],
        ['code' => 'J02.9', 'name' => 'Acute pharyngitis, unspecified', 'desc' => 'Sore throat, difficulty swallowing, tonsillar erythema.'],
        ['code' => 'R11',   'name' => 'Nausea and vomiting', 'desc' => 'Episodes of nausea and vomiting, hydration assessed.'],
        ['code' => 'A90',   'name' => 'Dengue fever [classical dengue]', 'desc' => 'High fever, myalgia, rash, thrombocytopenia suspected.'],
        ['code' => 'B01.9', 'name' => 'Varicella without complication', 'desc' => 'Vesicular rash in crops, mild fever, pruritus.'],
    ];

    /**
     * Common prescriptions used in Philippine barangay health centers.
     */
    private array $prescriptions = [
        ['name' => 'Paracetamol',     'dosage' => '500mg',   'freq' => 'Every 4-6 hours as needed',   'route' => 'oral', 'days' => 5,  'instructions' => 'Take for fever or pain. Do not exceed 4g per day.', 'qty' => 20],
        ['name' => 'Amoxicillin',     'dosage' => '500mg',   'freq' => 'Every 8 hours',                'route' => 'oral', 'days' => 7,  'instructions' => 'Complete the full course even if symptoms improve.', 'qty' => 21],
        ['name' => 'Mefenamic Acid',  'dosage' => '500mg',   'freq' => 'Every 8 hours after meals',    'route' => 'oral', 'days' => 5,  'instructions' => 'Take after meals to reduce stomach irritation.', 'qty' => 15],
        ['name' => 'Losartan',        'dosage' => '50mg',    'freq' => 'Once daily',                   'route' => 'oral', 'days' => 30, 'instructions' => 'Take at the same time each day. Monitor blood pressure.', 'qty' => 30],
        ['name' => 'Metformin',       'dosage' => '500mg',   'freq' => 'Twice daily with meals',       'route' => 'oral', 'days' => 30, 'instructions' => 'Take with meals. Monitor blood sugar regularly.', 'qty' => 60],
        ['name' => 'Salbutamol',      'dosage' => '2mg',     'freq' => 'Every 8 hours as needed',      'route' => 'oral', 'days' => 7,  'instructions' => 'Use for wheezing or difficulty breathing.', 'qty' => 21],
        ['name' => 'Omeprazole',      'dosage' => '20mg',    'freq' => 'Once daily before breakfast',  'route' => 'oral', 'days' => 14, 'instructions' => 'Take 30 minutes before the first meal of the day.', 'qty' => 14],
        ['name' => 'Cefalexin',       'dosage' => '500mg',   'freq' => 'Every 6 hours',                'route' => 'oral', 'days' => 7,  'instructions' => 'Complete full antibiotic course.', 'qty' => 28],
        ['name' => 'Cotrimoxazole',   'dosage' => '800/160mg','freq' => 'Twice daily',                  'route' => 'oral', 'days' => 7,  'instructions' => 'Take with a full glass of water. Drink plenty of fluids.', 'qty' => 14],
        ['name' => 'Amlodipine',      'dosage' => '5mg',     'freq' => 'Once daily',                   'route' => 'oral', 'days' => 30, 'instructions' => 'Take at the same time daily. Avoid grapefruit.', 'qty' => 30],
        ['name' => 'Mebendazole',     'dosage' => '500mg',   'freq' => 'Single dose',                  'route' => 'oral', 'days' => 1,  'instructions' => 'Chew or swallow tablet. May repeat after 2 weeks.', 'qty' => 1],
        ['name' => 'Cetirizine',      'dosage' => '10mg',    'freq' => 'Once daily at bedtime',        'route' => 'oral', 'days' => 7,  'instructions' => 'May cause drowsiness. Take at bedtime.', 'qty' => 7],
        ['name' => 'Lagundi Tablet',  'dosage' => '600mg',   'freq' => 'Three times daily',            'route' => 'oral', 'days' => 7,  'instructions' => 'Herbal medicine for cough. Take after meals.', 'qty' => 21],
        ['name' => 'Oral Rehydration Salts', 'dosage' => '1 sachet', 'freq' => 'After each loose stool', 'route' => 'oral', 'days' => 3, 'instructions' => 'Dissolve 1 sachet in 1 liter of clean water. Sip frequently.', 'qty' => 10],
    ];

    /**
     * EPI vaccines for children (Philippine schedule).
     */
    private array $vaccines = [
        ['name' => 'BCG',                     'doses' => 1, 'interval_days' => null],
        ['name' => 'Hepatitis B',             'doses' => 3, 'interval_days' => 30],
        ['name' => 'Pentavalent Vaccine (DPT-HepB-Hib)', 'doses' => 3, 'interval_days' => 28],
        ['name' => 'Oral Polio Vaccine (OPV)', 'doses' => 3, 'interval_days' => 28],
        ['name' => 'Inactivated Polio Vaccine (IPV)', 'doses' => 2, 'interval_days' => 56],
        ['name' => 'Pneumococcal Conjugate Vaccine (PCV)', 'doses' => 3, 'interval_days' => 28],
        ['name' => 'MMR Vaccine',             'doses' => 2, 'interval_days' => 180],
    ];

    /**
     * Chief complaints commonly encountered in barangay health centers.
     */
    private array $chiefComplaints = [
        'Cough and colds for 3 days',
        'Fever and body malaise for 2 days',
        'Loose bowel movement since yesterday',
        'Headache and dizziness',
        'Abdominal pain and bloating',
        'Difficulty of breathing',
        'Pain on urination',
        'Skin rash and itchiness',
        'Back pain for 1 week',
        'Sore throat and difficulty swallowing',
        'Toothache and gum swelling',
        'Red and watery eyes',
        'Elevated blood pressure on home monitoring',
        'Follow-up for diabetes management',
        'Prenatal check-up',
        'Nausea and vomiting',
        'Wound care and dressing change',
        'Child immunization',
        'General check-up and clearance',
        'Joint pain and swelling',
    ];

    public function run(): void
    {
        if (Patient::count() >= 60) {
            $this->command->info('Demo data already exists. Skipping DemoDataSeeder.');
            return;
        }

        $faker = Faker::create('fil_PH');

        DB::transaction(function () use ($faker) {
            $this->command->info('Seeding patients...');
            $patients = $this->seedPatients($faker);

            $this->command->info('Seeding appointments...');
            $appointments = $this->seedAppointments($faker, $patients);

            $this->command->info('Seeding medical records, diagnoses, and prescriptions...');
            $medicalRecords = $this->seedMedicalRecords($faker, $patients, $appointments);

            $this->command->info('Seeding immunization records...');
            $this->seedImmunizations($faker, $patients);

            $this->command->info('Seeding vital sign records...');
            $this->seedVitalSigns($faker, $patients, $medicalRecords);

            $this->command->info('Seeding maternal records...');
            $this->seedMaternalRecords($faker, $patients);

            $this->command->info('Seeding SMS logs...');
            $this->seedSmsLogs($faker, $patients);

            $this->command->info('Demo data seeding completed successfully.');
        });
    }

    /**
     * Create 60 patients with realistic Filipino data.
     */
    private function seedPatients(\Faker\Generator $faker): array
    {
        $patients = [];
        $municipality = 'San Pablo City';
        $province = 'Laguna';

        for ($i = 0; $i < 60; $i++) {
            $sex = $faker->randomElement(['male', 'female']);
            $firstName = $sex === 'male'
                ? $faker->randomElement($this->maleFirstNames)
                : $faker->randomElement($this->femaleFirstNames);

            // Mix of ages: children (0-12), teens (13-17), adults (18-59), seniors (60+)
            $ageGroup = $faker->randomElement(['child', 'child', 'teen', 'adult', 'adult', 'adult', 'adult', 'senior']);
            $dob = match ($ageGroup) {
                'child'  => $faker->dateTimeBetween('-12 years', '-6 months'),
                'teen'   => $faker->dateTimeBetween('-17 years', '-13 years'),
                'adult'  => $faker->dateTimeBetween('-59 years', '-18 years'),
                'senior' => $faker->dateTimeBetween('-85 years', '-60 years'),
            };

            $civilStatus = match ($ageGroup) {
                'child', 'teen' => 'single',
                default => $faker->randomElement(['single', 'married', 'married', 'married', 'widowed', 'separated']),
            };

            $houseNumber = $faker->numberBetween(1, 500);
            $street = $faker->randomElement($this->streetNames);
            $address = "{$houseNumber} {$street} Street";

            $allergies = $faker->randomElement([
                null, 'None', 'Penicillin', 'Sulfa drugs', 'Seafood',
                'Aspirin', 'Dust', 'Pollen', 'None known',
            ]);

            $conditions = $faker->randomElement([
                null, 'None', 'Hypertension', 'Diabetes Mellitus Type 2',
                'Asthma', 'Hypertension, Diabetes', 'None known',
                'Arthritis', 'GERD',
            ]);

            $patient = Patient::create([
                'first_name'              => $firstName,
                'middle_name'             => $faker->randomElement($this->middleNames),
                'last_name'               => $faker->randomElement($this->lastNames),
                'date_of_birth'           => Carbon::instance($dob)->format('Y-m-d'),
                'sex'                     => $sex,
                'civil_status'            => $civilStatus,
                'address'                 => $address,
                'barangay'                => $faker->randomElement($this->barangays),
                'municipality'            => $municipality,
                'province'                => $province,
                'phone'                   => '09' . $faker->numerify('#########'),
                'emergency_contact_name'  => $faker->randomElement($this->maleFirstNames + $this->femaleFirstNames) . ' ' . $faker->randomElement($this->lastNames),
                'emergency_contact_phone' => '09' . $faker->numerify('#########'),
                'blood_type'              => $faker->randomElement(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-']),
                'allergies'               => $allergies,
                'existing_conditions'     => $conditions,
                'philhealth_number'       => $faker->boolean(60) ? $faker->numerify('##-#########-#') : null,
                'registered_by'           => $faker->randomElement([1, 2, 3, 4]),
            ]);

            $patients[] = $patient;
        }

        return $patients;
    }

    /**
     * Create 250 appointments spread across the past 6 months and upcoming 2 weeks.
     */
    private function seedAppointments(\Faker\Generator $faker, array $patients): array
    {
        $appointments = [];
        $now = Carbon::now();
        $types = ['consultation', 'follow_up', 'prenatal', 'immunization', 'dental', 'laboratory', 'other'];
        $sources = ['walk_in', 'sms', 'online', 'phone'];
        $times = ['08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
                  '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00'];

        $reasons = [
            'consultation'  => ['General check-up', 'Cough and colds', 'Headache', 'Stomach pain', 'Skin rash', 'Fever', 'Dizziness'],
            'follow_up'     => ['Blood pressure monitoring', 'Diabetes follow-up', 'Post-treatment check', 'Lab results review', 'Wound check'],
            'prenatal'      => ['Monthly prenatal check-up', 'First prenatal visit', 'Prenatal ultrasound follow-up'],
            'immunization'  => ['Child immunization schedule', 'Catch-up immunization', 'Vaccine booster'],
            'dental'        => ['Tooth extraction', 'Dental check-up', 'Toothache', 'Dental cleaning'],
            'laboratory'    => ['Blood test', 'Urinalysis', 'Fasting blood sugar', 'CBC', 'Sputum exam'],
            'other'         => ['High fever', 'Difficulty breathing', 'Severe abdominal pain', 'Injury', 'Allergic reaction'],
        ];

        // 220 past appointments (past 6 months)
        for ($i = 0; $i < 220; $i++) {
            $appointmentDate = $faker->dateTimeBetween('-6 months', '-1 day');
            $type = $faker->randomElement($types);

            // Past appointments: mostly completed
            $status = $faker->randomElement([
                'completed', 'completed', 'completed', 'completed', 'completed',
                'completed', 'completed', 'cancelled', 'no_show',
            ]);

            $appointment = Appointment::create([
                'patient_id'       => $faker->randomElement($patients)->id,
                'assigned_to'      => $faker->randomElement([2, 3]),
                'created_by'       => $faker->randomElement([1, 2, 3, 4]),
                'appointment_date' => Carbon::instance($appointmentDate)->format('Y-m-d'),
                'appointment_time' => $faker->randomElement($times),
                'duration_minutes' => $faker->randomElement([15, 20, 30, 30, 30, 45, 60]),
                'type'             => $type,
                'source'           => $faker->randomElement($sources),
                'status'           => $status,
                'reason'           => $faker->randomElement($reasons[$type]),
                'notes'            => $faker->boolean(30) ? $faker->sentence() : null,
            ]);

            $appointments[] = $appointment;
        }

        // 30 future appointments (upcoming 2 weeks)
        for ($i = 0; $i < 30; $i++) {
            $appointmentDate = $faker->dateTimeBetween('+1 day', '+14 days');
            $type = $faker->randomElement($types);

            $appointment = Appointment::create([
                'patient_id'       => $faker->randomElement($patients)->id,
                'assigned_to'      => $faker->randomElement([2, 3]),
                'created_by'       => $faker->randomElement([1, 2, 3, 4]),
                'appointment_date' => Carbon::instance($appointmentDate)->format('Y-m-d'),
                'appointment_time' => $faker->randomElement($times),
                'duration_minutes' => $faker->randomElement([15, 20, 30, 30, 30, 45, 60]),
                'type'             => $type,
                'source'           => $faker->randomElement($sources),
                'status'           => $faker->randomElement(['scheduled', 'confirmed']),
                'reason'           => $faker->randomElement($reasons[$type]),
                'notes'            => $faker->boolean(20) ? $faker->sentence() : null,
            ]);

            $appointments[] = $appointment;
        }

        return $appointments;
    }

    /**
     * Create 120 medical records with diagnoses and prescriptions.
     */
    private function seedMedicalRecords(\Faker\Generator $faker, array $patients, array $appointments): array
    {
        $medicalRecords = [];
        $recordTypes = ['consultation', 'prenatal', 'immunization', 'dental', 'other'];

        // Get completed past appointments for linking
        $completedAppointments = array_filter($appointments, fn ($a) => $a->status === 'completed');
        $completedAppointments = array_values($completedAppointments);
        $usedAppointmentIds = [];

        for ($i = 0; $i < 120; $i++) {
            $patient = $faker->randomElement($patients);
            $recordType = $faker->randomElement($recordTypes);
            $visitDate = $faker->dateTimeBetween('-6 months', 'now');

            // Link to a completed appointment if available (about 70% of the time)
            $appointmentId = null;
            if ($faker->boolean(70) && count($completedAppointments) > 0) {
                // Find an unused appointment for this patient
                foreach ($completedAppointments as $key => $apt) {
                    if ($apt->patient_id === $patient->id && !in_array($apt->id, $usedAppointmentIds)) {
                        $appointmentId = $apt->id;
                        $usedAppointmentIds[] = $apt->id;
                        $visitDate = $apt->appointment_date;
                        break;
                    }
                }
            }

            $complaint = $faker->randomElement($this->chiefComplaints);

            $physicalExams = [
                'Alert, conscious, coherent. Not in distress. BP and vitals within normal limits.',
                'Febrile, slightly dehydrated. Throat erythematous. Lungs clear to auscultation.',
                'Afebrile. Abdomen soft, non-tender. Bowel sounds normoactive.',
                'Skin rash noted on bilateral upper extremities. No discharge. No lymphadenopathy.',
                'Lungs with wheezes bilaterally. No retractions. O2 sat adequate.',
                'Abdomen with epigastric tenderness on palpation. No guarding or rigidity.',
                'Suprapubic tenderness noted. No CVA tenderness. Urinalysis ordered.',
                'Ambulatory, well-nourished. Blood pressure elevated. Fundoscopy normal.',
            ];

            $plans = [
                'Prescribed medications as below. Follow-up in 5 days if symptoms persist.',
                'Increase oral fluid intake. Rest. Return if fever persists beyond 3 days.',
                'Continue current medications. Monitor blood pressure daily. Follow-up in 2 weeks.',
                'Refer to municipal health office for further evaluation if no improvement.',
                'Start antibiotic therapy. Complete the full course. Return for follow-up.',
                'Diet modification advised. Avoid fatty and spicy food. Medications prescribed.',
                'Counseled on hygiene and sanitation. Oral rehydration initiated.',
                'Prescribed symptomatic treatment. Referral if worsening symptoms.',
            ];

            $medicalRecord = MedicalRecord::create([
                'patient_id'                => $patient->id,
                'appointment_id'            => $appointmentId,
                'attending_user_id'         => $faker->randomElement([2, 3]),
                'visit_date'                => Carbon::instance($visitDate instanceof Carbon ? $visitDate->toDateTime() : $visitDate)->format('Y-m-d'),
                'chief_complaint'           => $complaint,
                'history_of_present_illness' => $this->generateHPI($faker, $complaint),
                'physical_examination'      => $faker->randomElement($physicalExams),
                'assessment'                => 'Assessment documented. See diagnosis.',
                'plan'                      => $faker->randomElement($plans),
                'record_type'               => $recordType,
            ]);

            $medicalRecords[] = $medicalRecord;

            // Create 1-2 diagnoses per medical record
            $diagCount = $faker->randomElement([1, 1, 1, 2]);
            $selectedDiagnoses = $faker->randomElements($this->diagnoses, $diagCount);

            foreach ($selectedDiagnoses as $idx => $diag) {
                Diagnosis::create([
                    'medical_record_id' => $medicalRecord->id,
                    'icd_code'          => $diag['code'],
                    'diagnosis_name'    => $diag['name'],
                    'description'       => $diag['desc'],
                    'type'              => $idx === 0 ? 'primary' : 'secondary',
                ]);
            }

            // Create 1-3 prescriptions per medical record (about 85% of records)
            if ($faker->boolean(85)) {
                $rxCount = $faker->randomElement([1, 1, 2, 2, 3]);
                $selectedRx = $faker->randomElements($this->prescriptions, $rxCount);

                foreach ($selectedRx as $rx) {
                    Prescription::create([
                        'medical_record_id' => $medicalRecord->id,
                        'medication_name'   => $rx['name'],
                        'dosage'            => $rx['dosage'],
                        'frequency'         => $rx['freq'],
                        'route'             => $rx['route'],
                        'duration_days'     => $rx['days'],
                        'instructions'      => $rx['instructions'],
                        'quantity'          => $rx['qty'],
                    ]);
                }
            }
        }

        return $medicalRecords;
    }

    /**
     * Create 80 immunization records.
     */
    private function seedImmunizations(\Faker\Generator $faker, array $patients): void
    {
        // Select child patients (under 12) for immunization records
        $childPatients = array_filter($patients, fn ($p) => $p->date_of_birth->age < 12);
        $childPatients = array_values($childPatients);

        // If not enough children, include teens too
        if (count($childPatients) < 10) {
            $childPatients = array_filter($patients, fn ($p) => $p->date_of_birth->age < 18);
            $childPatients = array_values($childPatients);
        }

        $sites = ['left arm', 'right arm', 'left thigh', 'right thigh'];
        $count = 0;

        while ($count < 80) {
            $patient = $faker->randomElement($childPatients);
            $vaccine = $faker->randomElement($this->vaccines);

            // Generate dose records for this vaccine
            $dosesToCreate = $faker->numberBetween(1, $vaccine['doses']);

            for ($dose = 1; $dose <= $dosesToCreate && $count < 80; $dose++) {
                $dateAdministered = $faker->dateTimeBetween('-5 years', 'now');
                $nextDoseDue = null;

                if ($dose < $vaccine['doses'] && $vaccine['interval_days']) {
                    $nextDoseDue = Carbon::instance($dateAdministered)->addDays($vaccine['interval_days'])->format('Y-m-d');
                }

                $adverseReaction = $faker->randomElement([
                    null, null, null, null, null, null, null, null,
                    'Mild fever', 'Redness at injection site', 'Slight swelling at site',
                ]);

                Immunization::create([
                    'patient_id'        => $patient->id,
                    'medical_record_id' => null,
                    'administered_by'   => $faker->randomElement([2, 3]),
                    'vaccine_name'      => $vaccine['name'],
                    'dose_number'       => $dose,
                    'date_administered' => Carbon::instance($dateAdministered)->format('Y-m-d'),
                    'next_dose_due'     => $nextDoseDue,
                    'lot_number'        => strtoupper($faker->bothify('??####??')),
                    'site'              => $faker->randomElement($sites),
                    'adverse_reactions' => $adverseReaction,
                ]);

                $count++;
            }
        }
    }

    /**
     * Create 40 vital sign records.
     */
    private function seedVitalSigns(\Faker\Generator $faker, array $patients, array $medicalRecords): void
    {
        $usedMedicalRecordIds = [];

        for ($i = 0; $i < 40; $i++) {
            $patient = $faker->randomElement($patients);
            $age = $patient->date_of_birth->age;

            // Try to link to a medical record for this patient
            $medicalRecordId = null;
            foreach ($medicalRecords as $mr) {
                if ($mr->patient_id === $patient->id && !in_array($mr->id, $usedMedicalRecordIds)) {
                    $medicalRecordId = $mr->id;
                    $usedMedicalRecordIds[] = $mr->id;
                    break;
                }
            }

            // Generate age-appropriate vital signs
            $isChild = $age < 12;
            $isSenior = $age >= 60;

            $temperature = $faker->randomFloat(1, 36.0, 38.5);
            $systolicBp = $isChild ? $faker->numberBetween(80, 110) : ($isSenior ? $faker->numberBetween(120, 160) : $faker->numberBetween(100, 140));
            $diastolicBp = $isChild ? $faker->numberBetween(50, 70) : ($isSenior ? $faker->numberBetween(70, 95) : $faker->numberBetween(60, 90));
            $heartRate = $isChild ? $faker->numberBetween(80, 120) : $faker->numberBetween(60, 100);
            $respiratoryRate = $isChild ? $faker->numberBetween(20, 30) : $faker->numberBetween(14, 22);
            $oxygenSat = $faker->randomFloat(1, 95.0, 100.0);
            $weightKg = $isChild ? $faker->randomFloat(2, 10.0, 40.0) : $faker->randomFloat(2, 45.0, 95.0);
            $heightCm = $isChild ? $faker->randomFloat(2, 80.0, 150.0) : $faker->randomFloat(2, 148.0, 180.0);

            $vitalNotes = $faker->randomElement([
                null, null, null,
                'Within normal limits.',
                'Slightly elevated BP, advised rest.',
                'Patient reports feeling well.',
                'Low-grade fever noted.',
                'Vital signs stable.',
            ]);

            VitalSign::create([
                'patient_id'        => $patient->id,
                'medical_record_id' => $medicalRecordId,
                'recorded_by'       => $faker->randomElement([2, 3, 4]),
                'temperature'       => $temperature,
                'systolic_bp'       => $systolicBp,
                'diastolic_bp'      => $diastolicBp,
                'heart_rate'        => $heartRate,
                'respiratory_rate'  => $respiratoryRate,
                'oxygen_saturation' => $oxygenSat,
                'weight_kg'         => $weightKg,
                'height_cm'         => $heightCm,
                // bmi auto-calculated by model
                'notes'             => $vitalNotes,
                'recorded_at'       => $faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * Create 15 maternal records for female adult patients.
     */
    private function seedMaternalRecords(\Faker\Generator $faker, array $patients): void
    {
        // Select female patients of childbearing age (15-45)
        $femalePatients = array_filter($patients, function ($p) {
            $age = $p->date_of_birth->age;
            return $p->sex === 'female' && $age >= 15 && $age <= 45;
        });
        $femalePatients = array_values($femalePatients);

        if (count($femalePatients) === 0) {
            return;
        }

        $statuses = ['prenatal', 'prenatal', 'prenatal', 'delivered', 'delivered', 'postnatal'];
        $complications = [
            null, null, null, null, null,
            'Gestational diabetes', 'Pre-eclampsia', 'Anemia',
            'Threatened abortion', 'Hyperemesis gravidarum',
        ];

        $usedPatientIds = [];

        for ($i = 0; $i < 15; $i++) {
            // Try to use different patients, but allow repeats if needed
            $patient = null;
            foreach ($femalePatients as $fp) {
                if (!in_array($fp->id, $usedPatientIds)) {
                    $patient = $fp;
                    $usedPatientIds[] = $fp->id;
                    break;
                }
            }
            if (!$patient) {
                // Allow repeats (second pregnancy)
                $patient = $faker->randomElement($femalePatients);
            }

            $status = $faker->randomElement($statuses);
            $gravida = $faker->numberBetween(1, 5);
            $para = max(0, $gravida - $faker->numberBetween(1, 2));
            $abortion = $faker->randomElement([0, 0, 0, 0, 1]);

            $deliveryDate = null;
            $deliveryType = null;

            if ($status === 'prenatal') {
                // Currently pregnant: LMP within the past 9 months
                $lmp = $faker->dateTimeBetween('-8 months', '-1 month');
            } elseif ($status === 'delivered') {
                // Already delivered: LMP ~10-12 months ago
                $lmp = $faker->dateTimeBetween('-12 months', '-10 months');
                $deliveryDate = Carbon::instance($lmp)->addDays($faker->numberBetween(259, 294))->format('Y-m-d');
                $deliveryType = $faker->randomElement(['normal_vaginal', 'normal_vaginal', 'normal_vaginal', 'cesarean_section', 'assisted']);
            } else {
                // Postpartum: delivered recently
                $lmp = $faker->dateTimeBetween('-11 months', '-9 months');
                $deliveryDate = Carbon::instance($lmp)->addDays($faker->numberBetween(265, 285))->format('Y-m-d');
                $deliveryType = $faker->randomElement(['normal_vaginal', 'normal_vaginal', 'cesarean_section']);
            }

            $notes = $faker->randomElement([
                null,
                'Regular prenatal visits. Compliant with iron and folate supplements.',
                'First pregnancy. No known complications.',
                'High-risk pregnancy. Close monitoring recommended.',
                'Advised hospital delivery. Blood typing done.',
                'Nutritional counseling provided. Weight gain monitored.',
            ]);

            MaternalRecord::create([
                'patient_id'             => $patient->id,
                'last_menstrual_period'  => Carbon::instance($lmp)->format('Y-m-d'),
                // expected_delivery_date auto-calculated from LMP if empty
                'gravida'                => $gravida,
                'para'                   => $para,
                'abortion'               => $abortion,
                'status'                 => $status,
                'delivery_date'          => $deliveryDate,
                'delivery_type'          => $deliveryType,
                'complications'          => $faker->randomElement($complications),
                'notes'                  => $notes,
            ]);
        }
    }

    /**
     * Create 30 SMS log entries.
     */
    private function seedSmsLogs(\Faker\Generator $faker, array $patients): void
    {
        $smsTypes = ['appointment_reminder', 'appointment_confirmation', 'immunization_reminder', 'general'];
        $smsStatuses = ['sent', 'delivered', 'delivered', 'delivered', 'failed', 'pending'];

        $messageTemplates = [
            'appointment_reminder' => [
                'Magandang araw po! Ito po ay paalala na may appointment kayo sa Barangay Health Center bukas, %s. Maraming salamat po.',
                'Good day! This is a reminder of your appointment at the Barangay Health Center on %s. Please come on time.',
                'Reminder: You have an upcoming appointment at BHC on %s. Please bring your PhilHealth ID.',
            ],
            'appointment_confirmation' => [
                'Your appointment on %s has been confirmed. Please arrive 15 minutes before your schedule.',
                'Appointment confirmed for %s at the Barangay Health Center. Salamat po!',
            ],
            'immunization_reminder' => [
                'Paalala po: Ang inyong anak ay may schedule na bakuna sa Barangay Health Center sa %s. Huwag po kalimutan.',
                'Immunization reminder: Your child is due for vaccination on %s at the BHC. Please bring the immunization card.',
                'Reminder: Next immunization dose is due on %s. Please visit the Barangay Health Center.',
            ],
            'general' => [
                'Libreng check-up sa Barangay Health Center ngayong %s. Pumunta na po kayo!',
                'The Barangay Health Center will conduct a medical mission on %s. All residents are welcome.',
                'Blood pressure and blood sugar monitoring available at BHC every Monday and Wednesday.',
            ],
        ];

        for ($i = 0; $i < 30; $i++) {
            $patient = $faker->randomElement($patients);
            $type = $faker->randomElement($smsTypes);
            $status = $faker->randomElement($smsStatuses);
            $sentAt = $faker->dateTimeBetween('-3 months', 'now');

            $dateStr = Carbon::instance($sentAt)->addDays($faker->numberBetween(1, 7))->format('F j, Y');
            $templates = $messageTemplates[$type];
            $message = sprintf($faker->randomElement($templates), $dateStr);

            $errorMessage = null;
            if ($status === 'failed') {
                $errorMessage = $faker->randomElement([
                    'Number not reachable',
                    'Invalid phone number format',
                    'SMS gateway timeout',
                    'Insufficient credits',
                ]);
            }

            SmsLog::create([
                'recipient_phone'     => $patient->phone,
                'patient_id'          => $patient->id,
                'triggered_by'        => $faker->randomElement([1, 2, 3, 4, null]),
                'message'             => $message,
                'type'                => $type,
                'direction'           => 'outbound',
                'status'              => $status,
                'provider'            => $faker->randomElement(['semaphore', 'vonage', 'twilio']),
                'provider_message_id' => $status !== 'failed' ? $faker->uuid() : null,
                'error_message'       => $errorMessage,
                'sent_at'             => $status !== 'pending' ? Carbon::instance($sentAt)->format('Y-m-d H:i:s') : null,
            ]);
        }
    }

    /**
     * Generate a History of Present Illness narrative based on the chief complaint.
     */
    private function generateHPI(\Faker\Generator $faker, string $complaint): string
    {
        $duration = $faker->randomElement(['2 days', '3 days', '1 week', '5 days', 'yesterday', '4 days']);
        $onset = $faker->randomElement(['gradual', 'sudden', 'insidious']);
        $severity = $faker->randomElement(['mild', 'moderate', 'moderate to severe']);

        $narratives = [
            "Patient reports {$complaint} with {$onset} onset approximately {$duration} ago. "
            . "Severity is described as {$severity}. ",
            "A {$faker->numberBetween(20, 65)}-year-old patient presents with {$complaint}. "
            . "Symptoms started {$duration} ago with {$onset} onset. ",
            "Patient came in due to {$complaint} persisting for {$duration}. "
            . "The condition is {$severity} and {$onset} in nature. ",
        ];

        $additionalHistory = $faker->randomElement([
            'No associated fever or chills reported.',
            'Patient has taken over-the-counter medications with partial relief.',
            'No previous episodes of similar symptoms.',
            'History of similar episodes in the past, managed conservatively.',
            'No known food or drug triggers identified.',
            'Patient denies any recent travel or sick contacts.',
            'Self-medicated with paracetamol prior to consultation.',
            'Associated symptoms include fatigue and loss of appetite.',
        ]);

        return $faker->randomElement($narratives) . $additionalHistory;
    }
}
