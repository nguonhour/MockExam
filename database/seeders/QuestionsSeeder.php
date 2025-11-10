<?php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\exams;
use App\Models\Questions;
use App\Models\Subjects;
use App\Models\Universities;
use App\Models\User;

class QuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = storage_path('app/data/questions.json');

        if (!file_exists($jsonPath)) {
            $this->command->error("JSON file not found at path: $jsonPath");
            return;
        }
        
        $jsonData = file_get_contents($jsonPath);
        $question = json_decode($jsonData, true);

        if (json_last_error() != JSON_ERROR_NONE) {
            $this->command->error("Error decoding JSON: " . json_last_error_msg());
            return;
        }
        
        if (!isset($question['questions']) || !is_array($question['questions'])) {
            $this->command->error("Invalid JSON structure");
            return;
        }

        DB::beginTransaction();
        
        try {
            $systemUser = User::firstOrCreate(
                ['email' => 'system@admin.com'],
                [
                    'name' => 'System Admin',
                    'password' => Hash::make('securepassword'),
                    'user_type' => 'superadmin',
                    'email_verified_at' => now(),
                ]
            );

            $state = [
                'total_questions' => 0,
                'by_type' => [],
                'by_difficulty' => [],
            ];

            foreach ($question['questions'] as $item) {
                $universityCode = $item['university_code'] ?? 'GEN';
                $subjectCode = $item['subject_code'] ?? 'GEN101';
                $examTitle = $item['exam_title'] ?? 'General Knowledge';
                $country = $item['country'] ?? 'Global';

                $university = Universities::where('code', $universityCode)->first();
                if (!$university) {
                    $this->command->warn("University with code $universityCode not found. Skipping.");
                    continue;
                }

                $subject = Subjects::where('code', $subjectCode)
                    ->where('university_id', $university->id)
                    ->first();
                if (!$subject) {
                    $this->command->warn("Subject with code $subjectCode not found for University $universityCode. Skipping.");
                    continue;
                }

                $exam = Exams::where('title', $examTitle)
                    ->where('subject_id', $subject->id)
                    ->where('university_id', $university->id)
                    ->first();
                
                if (!$exam) {
                    $this->command->warn("Exam with title '$examTitle' not found. Skipping.");
                    continue;
                }

                $this->command->info("Seeding questions for University: {$university->name}, Subject: {$subject->name}");

                foreach ($item['questions'] as $index => $questionData) {
                    $difficultyMap = [
                        1 => 'easy',
                        2 => 'medium',
                        3 => 'hard',
                    ];
                    $difficulty = $difficultyMap[$questionData['difficulty_level'] ?? 2] ?? 'medium';

                    $questionRecord = Questions::create([
                        'exam_id' => $exam->id,
                        'subject_id' => $subject->id,
                        'university_id' => $university->id,
                        'category_id' => null,
                        'country' => $country,
                        'created_by' => $systemUser->id,
                        
                        'title' => $questionData['question_text'] ?? '',
                        'description' => $questionData['explanation'] ?? '',
                        'question_type' => $questionData['question_type'] ?? 'multiple_choice',
                        'image_url' => $questionData['image_url'] ?? null,
                        'choices' => $questionData['options'] ?? [],
                        'choice_images' => null,
                        'correct_answer' => $questionData['correct_answer'] ?? '',
                        'explanation' => $questionData['explanation'] ?? null,
                        'difficulty_level' => $difficulty,
                        'tags' => null,
                        'reference_materials' => null,
                        'learning_objectives' => null,
                        'points' => $questionData['marks'] ?? 1,
                        'time_limit' => null,
                        'order' => $index + 1,
                        'is_active' => $questionData['is_active'] ?? true,
                    ]);

                    // Attach to exam_question pivot table
                    DB::table('exam_question')->updateOrInsert(
                        [
                            'exam_id' => $exam->id,
                            'question_id' => $questionRecord->id,
                        ],
                        [
                            'question_order' => $index + 1,
                            'marks' => $questionData['marks'] ?? 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );

                    $state['total_questions']++;

                    $type = $questionData['question_type'] ?? 'multiple_choice';
                    if (!isset($state['by_type'][$type])) {
                        $state['by_type'][$type] = 0;
                    }
                    $state['by_type'][$type]++;

                    $difficultyLevel = $questionData['difficulty_level'] ?? 2;
                    if (!isset($state['by_difficulty'][$difficultyLevel])) {
                        $state['by_difficulty'][$difficultyLevel] = 0;
                    }
                    $state['by_difficulty'][$difficultyLevel]++;
                }

                $this->command->info("  ✓ Created " . count($item['questions']) . " questions");
            }

            DB::commit();

            $this->command->info("\n=== Questions Import Summary ===");
            $this->command->info("Total Questions: {$state['total_questions']}");
            
            $this->command->info("\nBy Question Type:");
            foreach ($state['by_type'] as $type => $count) {
                $this->command->info("  - {$type}: {$count}");
            }

            $this->command->info("\nBy Difficulty Level:");
            foreach ($state['by_difficulty'] as $level => $count) {
                $this->command->info("  - Level {$level}: {$count}");
            }

            $this->command->info("\n✓ Questions import completed successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Import failed: ' . $e->getMessage());
            $this->command->error('Line: ' . $e->getLine());
            $this->command->error('File: ' . $e->getFile());
            throw $e;
        }
    }
}