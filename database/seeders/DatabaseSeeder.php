<?php

namespace Database\Seeders;

use App\Models\CandidateProfile;
use App\Models\JobListing;
use App\Models\PreparationQuestion;
use App\Models\PreparationTest;
use App\Models\PreparationTrack;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ],
        );

        CandidateProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => '9999999999',
                'location' => 'Kolkata',
                'skills' => ['PHP', 'Laravel', 'MySQL', 'JavaScript', 'HTML', 'CSS'],
                'education' => 'B.Tech in Computer Science',
                'experience_summary' => 'Built CRUD apps, admin dashboards, REST APIs, and job portals using Laravel and MySQL.',
                'total_experience_years' => 2,
                'preferred_job_type' => 'Full Time',
                'target_companies' => ['TCS', 'Infosys', 'Wipro'],
                'preferred_domains' => ['Software', 'Government Tech'],
                'resume_text' => 'Laravel developer with 2 years experience in PHP, MySQL, JavaScript and REST API development.',
                'ai_summary' => 'Seeded demo profile for MVP walkthrough.',
                'is_resume_parsed' => true,
            ],
        );

        $tracks = collect([
            [
                'title' => 'TCS Placement Prep',
                'slug' => 'tcs-placement-prep',
                'category' => 'Company',
                'description' => 'Aptitude, reasoning, coding basics, and interview prep for service-based company roles.',
                'readiness_tips' => ['Revise aptitude shortcuts', 'Practice output-based coding', 'Prepare HR answers'],
            ],
            [
                'title' => 'Banking Exam Prep',
                'slug' => 'banking-exam-prep',
                'category' => 'Government',
                'description' => 'Focus on quantitative aptitude, reasoning, English, and current affairs.',
                'readiness_tips' => ['Daily mock tests', 'Speed maths practice', 'Section-wise revision'],
            ],
            [
                'title' => 'SSC CGL Prep',
                'slug' => 'ssc-cgl-prep',
                'category' => 'Government',
                'description' => 'General intelligence, aptitude, English, and tier-wise discipline.',
                'readiness_tips' => ['Time-box every section', 'Track weak topics', 'Attempt previous year papers'],
            ],
        ])->map(fn (array $track) => PreparationTrack::updateOrCreate(['slug' => $track['slug']], $track))->keyBy('slug');

        collect([
            [
                'track' => 'tcs-placement-prep',
                'title' => 'TCS Aptitude Sprint',
                'type' => 'aptitude',
                'difficulty' => 'intermediate',
                'duration_minutes' => 20,
                'passing_score' => 60,
                'instructions' => 'Answer all MCQs. Focus on accuracy and speed.',
                'questions' => [
                    [
                        'question' => 'If a number is increased by 20% and then reduced by 20%, what is the net change?',
                        'options' => ['No change', '4% decrease', '4% increase', '8% decrease'],
                        'correct_answer' => '4% decrease',
                        'explanation' => '1.2 x 0.8 = 0.96, which is 4% lower than the original.',
                    ],
                    [
                        'question' => 'Choose the odd one out.',
                        'options' => ['Queue', 'Stack', 'Array', 'Recursion'],
                        'correct_answer' => 'Recursion',
                        'explanation' => 'Recursion is a technique, the others are data structures.',
                    ],
                ],
            ],
            [
                'track' => 'banking-exam-prep',
                'title' => 'Banking Reasoning Drill',
                'type' => 'reasoning',
                'difficulty' => 'beginner',
                'duration_minutes' => 15,
                'passing_score' => 50,
                'instructions' => 'Solve carefully before the timer ends.',
                'questions' => [
                    [
                        'question' => 'In a code language, CAT = DBU. Then DOG = ?',
                        'options' => ['EPH', 'EOG', 'EOH', 'FQI'],
                        'correct_answer' => 'EPH',
                        'explanation' => 'Each letter is shifted by one.',
                    ],
                ],
            ],
            [
                'track' => 'ssc-cgl-prep',
                'title' => 'SSC Quant Basics',
                'type' => 'aptitude',
                'difficulty' => 'beginner',
                'duration_minutes' => 15,
                'passing_score' => 50,
                'instructions' => 'Attempt basic arithmetic questions first.',
                'questions' => [
                    [
                        'question' => 'What is 25% of 320?',
                        'options' => ['40', '60', '80', '100'],
                        'correct_answer' => '80',
                        'explanation' => '320 / 4 = 80.',
                    ],
                ],
            ],
        ])->each(function (array $testData) use ($tracks): void {
            $track = $tracks->get($testData['track']);

            $test = PreparationTest::updateOrCreate(
                [
                    'preparation_track_id' => $track->id,
                    'title' => $testData['title'],
                ],
                [
                    'type' => $testData['type'],
                    'difficulty' => $testData['difficulty'],
                    'duration_minutes' => $testData['duration_minutes'],
                    'passing_score' => $testData['passing_score'],
                    'instructions' => $testData['instructions'],
                ],
            );

            foreach ($testData['questions'] as $questionData) {
                PreparationQuestion::updateOrCreate(
                    [
                        'preparation_test_id' => $test->id,
                        'question' => $questionData['question'],
                    ],
                    [
                        'question_type' => 'mcq',
                        'options' => $questionData['options'],
                        'correct_answer' => $questionData['correct_answer'],
                        'explanation' => $questionData['explanation'],
                    ],
                );
            }
        });

        collect([
            [
                'title' => 'Laravel Developer',
                'company' => 'TCS',
                'preparation_track_slug' => 'tcs-placement-prep',
                'location' => 'Kolkata',
                'employment_type' => 'Full Time',
                'sector' => 'Private',
                'experience_level' => '0-2 Years',
                'description' => 'Build internal tools, APIs, and candidate-facing web products using Laravel.',
                'skills_required' => ['PHP', 'Laravel', 'MySQL', 'REST API', 'Git'],
            ],
            [
                'title' => 'Full Stack Trainee',
                'company' => 'Infosys',
                'preparation_track_slug' => 'tcs-placement-prep',
                'location' => 'Bengaluru',
                'employment_type' => 'Full Time',
                'sector' => 'Private',
                'experience_level' => 'Fresher',
                'description' => 'Support frontend and backend delivery for enterprise applications.',
                'skills_required' => ['JavaScript', 'HTML', 'CSS', 'SQL', 'Problem Solving'],
            ],
            [
                'title' => 'Banking Operations Associate',
                'company' => 'National Banking Board',
                'preparation_track_slug' => 'banking-exam-prep',
                'location' => 'Remote',
                'employment_type' => 'Government',
                'sector' => 'Government',
                'experience_level' => 'Entry Level',
                'description' => 'Customer operations, documentation accuracy, and exam-based hiring pipeline.',
                'skills_required' => ['Aptitude', 'Reasoning', 'Excel', 'Communication'],
            ],
            [
                'title' => 'SSC Data Entry Operator',
                'company' => 'SSC',
                'preparation_track_slug' => 'ssc-cgl-prep',
                'location' => 'Delhi',
                'employment_type' => 'Government',
                'sector' => 'Government',
                'experience_level' => 'Entry Level',
                'description' => 'Exam-driven role with typing accuracy, process handling, and documentation.',
                'skills_required' => ['Typing', 'Aptitude', 'Reasoning', 'English'],
            ],
        ])->each(function (array $jobData) use ($tracks): void {
            JobListing::updateOrCreate(
                [
                    'title' => $jobData['title'],
                    'company' => $jobData['company'],
                ],
                [
                    'preparation_track_id' => $tracks[$jobData['preparation_track_slug']]->id,
                    'location' => $jobData['location'],
                    'employment_type' => $jobData['employment_type'],
                    'sector' => $jobData['sector'],
                    'experience_level' => $jobData['experience_level'],
                    'description' => $jobData['description'],
                    'skills_required' => $jobData['skills_required'],
                    'application_url' => 'https://example.com/apply/'.str($jobData['title'])->slug(),
                    'source' => 'manual',
                    'is_active' => true,
                ],
            );
        });
    }
}
