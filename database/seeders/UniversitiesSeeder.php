<?php

// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Str;
// use Illuminate\Support\Facades\Schema;
// use Illuminate\Support\Facades\Hash;

// class UniversitiesSeeder extends Seeder
// {
//     public function run()
//     {
//         $path = storage_path('app/data/universities.json');
//         if (!file_exists($path)) {
//             $this->command->error("File not found: {$path}");
//             return;
//         }

//         $json = json_decode(file_get_contents($path), true);
//         if (!isset($json['universities']) || !is_array($json['universities'])) {
//             $this->command->error("Invalid JSON structure");
//             return;
//         }

//         DB::transaction(function () use ($json) {
//             $now = now();

//             // Ensure there is at least one category and one user to satisfy FK constraints
//             $defaultCategoryId = DB::table('categories')->value('id');
//             if (!$defaultCategoryId) {
//                 $defaultCategoryId = DB::table('categories')->insertGetId([
//                     'name' => 'General',
//                     'slug' => 'general',
//                     'created_at' => $now,
//                     'updated_at' => $now,
//                 ]);
//             }

//             $defaultUserId = DB::table('users')->value('id');
//             if (!$defaultUserId) {
//                 $defaultUserId = DB::table('users')->insertGetId([
//                     'name' => 'System',
//                     'email' => 'system@example.com',
//                     'password' => Hash::make('password'),
//                     'email_verified_at' => $now,
//                     'created_at' => $now,
//                     'updated_at' => $now,
//                 ]);
//             }

//             foreach ($json['universities'] as $u) {
//                 $uniSlug = $u['slug'] ?? Str::slug($u['name'] ?? $u['code']);
//                 $universityId = DB::table('universities')->insertGetId([
//                     'created_by' => $u['created_by'] ?? $defaultUserId,
//                     'name'       => $u['name'] ?? null,
//                     'slug'       => $uniSlug,
//                     'description'=> $u['description'] ?? null,
//                     'code'       => $u['code'] ?? null,
//                     'country'    => $u['country'] ?? 'KH',
//                     'city'       => $u['city'] ?? null,
//                     'logo'       => $u['logo'] ?? null,
//                     'website'    => $u['website'] ?? null,
//                     'is_active'  => $u['is_active'] ?? true,
//                     'sort_order' => $u['sort_order'] ?? 0,
//                     'created_at' => $now,
//                     'updated_at' => $now,
//                 ]);

//                 if (empty($u['subjects']) || !is_array($u['subjects'])) {
//                     continue;
//                 }

//                 foreach ($u['subjects'] as $s) {
//                     $subjectSlug = $s['slug'] ?? Str::slug(($s['name'] ?? $s['code']) . "-{$u['code']}");
//                     $subjectId = DB::table('subjects')->insertGetId([
//                         'created_by' => $s['created_by'] ?? $defaultUserId,
//                         'university_id' => $universityId,
//                         'category_id' => $s['category_id'] ?? $defaultCategoryId,
//                         'name' => $s['name'] ?? null,
//                         'slug' => $subjectSlug,
//                         'description' => $s['description'] ?? null,
//                         'code' => $s['code'] ?? null,
//                         'icon' => $s['icon'] ?? null,
//                         'color' => $s['color'] ?? '#10B981',
//                         'level' => $s['level'] ?? 'beginner',
//                         'is_active' => $s['is_active'] ?? true,
//                         'sort_order' => $s['sort_order'] ?? 0,
//                         'created_at' => $now,
//                         'updated_at' => $now,
//                     ]);

//                     if (empty($s['exam']) || !Schema::hasTable('exams')) {
//                         continue;
//                     }

//                     $exam = $s['exam'];
//                     try {
//                         $examColumns = Schema::getColumnListing('exams');
//                         $examData = [];

//                         // link subject/university if table has those columns
//                         if (in_array('subject_id', $examColumns)) {
//                             $examData['subject_id'] = $subjectId;
//                         }
//                         if (in_array('university_id', $examColumns)) {
//                             $examData['university_id'] = $universityId;
//                         }

//                         // set category_id and created_by, falling back to defaults
//                         if (in_array('category_id', $examColumns)) {
//                             $examData['category_id'] = $exam['category_id'] ?? $s['category_id'] ?? $u['category_id'] ?? $defaultCategoryId;
//                         }
//                         if (in_array('created_by', $examColumns)) {
//                             $examData['created_by'] = $exam['created_by'] ?? $s['created_by'] ?? $u['created_by'] ?? $defaultUserId;
//                         }

//                         // map other common fields (title, description, level, duration, etc.)
//                         $fieldMap = [
//                             'title' => ['title'],
//                             'level' => ['level'],
//                             'duration_minutes' => ['duration_minutes', 'duration'],
//                             'total_questions' => ['total_questions', 'total_marks', 'questions'],
//                             'passing_score' => ['passing_score', 'passing_mark'],
//                             'is_published' => ['is_published', 'published'],
//                             'is_active' => ['is_active'],
//                             'published_at' => ['published_at', 'exam_date', 'date'],
//                         ];

//                         foreach ($fieldMap as $jsonKey => $candidates) {
//                             foreach ($candidates as $col) {
//                                 if (in_array($col, $examColumns)) {
//                                     $val = $exam[$jsonKey] ?? $exam[$col] ?? null;
//                                     $examData[$col] = is_array($val) ? json_encode($val) : $val;
//                                     break;
//                                 }
//                             }
//                         }

//                         // handle description separately: prefer explicit, else convert topics array to string, else use subject name
//                         if (in_array('description', $examColumns)) {
//                             $examData['description'] = $exam['description'] 
//                                 ?? (isset($exam['topics']) && is_array($exam['topics']) ? json_encode($exam['topics']) : null)
//                                 ?? $s['description']
//                                 ?? ($s['name'] ?? 'No description');
//                         }

//                         // ensure sensible defaults for required numeric/boolean fields
//                         // total_questions: prefer explicit, else use topics count, else 0
//                         if (in_array('total_questions', $examColumns) && (empty($examData['total_questions']) && $examData['total_questions'] !== 0)) {
//                             $examData['total_questions'] = $exam['total_questions']
//                                 ?? (isset($exam['topics']) && is_array($exam['topics']) ? count($exam['topics']) : null)
//                                 ?? 0;
//                         }

//                         // duration_minutes default fallback
//                         if (in_array('duration_minutes', $examColumns) && (empty($examData['duration_minutes']) && $examData['duration_minutes'] !== 0)) {
//                             $examData['duration_minutes'] = $exam['duration_minutes'] ?? 60;
//                         }

//                         // passing_score default
//                         if (in_array('passing_score', $examColumns) && !isset($examData['passing_score'])) {
//                             $examData['passing_score'] = $exam['passing_score'] ?? 60.00;
//                         }

//                         // booleans default
//                         if (in_array('is_published', $examColumns) && !isset($examData['is_published'])) {
//                             $examData['is_published'] = $exam['is_published'] ?? false;
//                         }
//                         if (in_array('is_active', $examColumns) && !isset($examData['is_active'])) {
//                             $examData['is_active'] = $exam['is_active'] ?? true;
//                         }

//                         // ensure there's a sensible title and level if table requires them
//                         if (in_array('title', $examColumns) && empty($examData['title'])) {
//                             $examData['title'] = $s['name'] ?? ($s['code'] ?? 'Exam');
//                         }
//                         if (in_array('level', $examColumns) && empty($examData['level'])) {
//                             $examData['level'] = $exam['level'] ?? 'basic';
//                         }

//                         // store topics if exams table has a topics-like column (separate from description)
//                         if (isset($exam['topics'])) {
//                             foreach (['topics','topics_json','topics_text'] as $col) {
//                                 if (in_array($col, $examColumns)) {
//                                     $examData[$col] = is_string($exam['topics']) ? $exam['topics'] : json_encode($exam['topics']);
//                                     break;
//                                 }
//                             }
//                         }

//                         // compute required NOT NULL columns (ignore auto_increment PKs like id)
//                         $requiredCols = collect(DB::select("
//                             SELECT COLUMN_NAME, EXTRA
//                             FROM INFORMATION_SCHEMA.COLUMNS
//                             WHERE TABLE_SCHEMA = DATABASE()
//                               AND TABLE_NAME = 'exams'
//                               AND IS_NULLABLE = 'NO'
//                               AND COLUMN_DEFAULT IS NULL
//                         "))->reject(function ($c) {
//                             return (isset($c->COLUMN_NAME) && $c->COLUMN_NAME === 'id')
//                                 || (isset($c->EXTRA) && stripos($c->EXTRA, 'auto_increment') !== false);
//                         })->pluck('COLUMN_NAME')->toArray();

//                         // ensure required columns exist in examData and are not null
//                         $missing = [];
//                         foreach ($requiredCols as $col) {
//                             if (!array_key_exists($col, $examData) || is_null($examData[$col])) {
//                                 $missing[] = $col;
//                             }
//                         }

//                         if (!empty($missing)) {
//                             $this->command->error('Exam insert skipped: missing required exam columns: ' . implode(', ', $missing) . " for subject {$s['code']} / uni {$u['code']}");
//                             continue;
//                         }

//                         if (!empty($examData)) {
//                             DB::table('exams')->insert($examData);
//                         }
//                     } catch (\Exception $e) {
//                         $this->command->error('Exam insert skipped: ' . $e->getMessage());
//                         continue;
//                     }
//                 }
//             }
//         });

//         $this->command->info('Universities import completed.');
//     }
// }

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\universities;
use App\Models\subjects;
use App\Models\exams;
use App\Models\categories;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UniversitiesSeeder extends Seeder
{
    public function run(): void
    {
        // Read the JSON file
        $jsonPath = storage_path('app/data/universities.json');
        
        if (!file_exists($jsonPath)) {
            $this->command->error("JSON file not found at: {$jsonPath}");
            return;
        }

        $jsonContent = file_get_contents($jsonPath);
        $data = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->command->error('JSON decode error: ' . json_last_error_msg());
            return;
        }

        if (!isset($data['universities']) || !is_array($data['universities'])) {
            $this->command->error('Invalid JSON structure: missing universities array');
            return;
        }

        DB::beginTransaction();

        try {
            $systemUser = User::firstOrCreate(
                ['email' => 'system@admin.com'],
                [
                    'name' => 'System Admin',
                    'password' => Hash::make('password'),
                    'user_type' => 'superadmin',
                    'email_verified_at' => now(),
                ]
            );
            // Create default categories if they don't exist
            $categories = $this->createDefaultCategories();

            $stats = [
                'universities' => 0,
                'subjects' => 0,
                'exams' => 0,
            ];

            foreach ($data['universities'] as $universityData) {
                // Create University
                $university = universities::create([
                    'created_by' => $systemUser->id,
                    'code' => $universityData['code'],
                    'name' => $universityData['name'],
                    'country' => $universityData['country'],
                    'city' => $universityData['city'] ?? null,
                    'is_active' => true,
                ]);

                $stats['universities']++;
                $this->command->info("Created university: {$university->name}");

                // Create Subjects and Exams
                if (isset($universityData['subjects']) && is_array($universityData['subjects'])) {
                    foreach ($universityData['subjects'] as $subjectData) {
                        // Create Subject
                        $subject = subjects::create([
                            'created_by' => $systemUser->id,
                            'university_id' => $university->id,
                            'code' => $subjectData['code'],
                            'name' => $subjectData['name'],
                            'description' => $subjectData['name'],
                            'is_active' => true,
                        ]);

                        $stats['subjects']++;
                        $this->command->info("  - Created subject: {$subject->name}");

                        // Create Exam if exam data exists
                        if (isset($subjectData['exam']) && is_array($subjectData['exam'])) {
                            $examData = $subjectData['exam'];
                            
                            // Determine category based on subject type
                            $categoryId = $this->getCategoryId($subjectData['name'], $categories);
                            
                            // Create exam title
                            $examTitle = $subject->name . ' - Entrance Exam';
                            
                            // Parse duration
                            $durationMinutes = $examData['duration_minutes'] ?? 120;
                            
                            // Parse total marks
                            $totalMarks = $examData['total_marks'] ?? 100;
                            
                            // Determine level based on code
                            $level = $this->determineLevel($subjectData['code']);
                            
                            // Calculate total questions (estimate 1 question per 2 marks for MCQ)
                            $totalQuestions = $examData['type'] === 'MCQ' ? 
                                ceil($totalMarks / 2) : 
                                ceil($totalMarks / 10);

                            $examCreateData = [
                                'subject_id' => $subject->id,
                                'university_id' => $university->id,
                                'category_id' => $categoryId,
                                'created_by' => $systemUser->id,
                                'title' => $examTitle,
                                'description' => $this->generateDescription($examData),
                                'level' => $level,
                                'duration_minutes' => $durationMinutes,
                                'total_questions' => $totalQuestions,
                                'passing_score' => 60.00,
                                'is_randomized' => false,
                                'is_published' => true,
                                'is_active' => true,
                                'published_at' => now(),
                            ];

                            // Only add questions_per_exam if it has a value
                            if (isset($examData['questions_per_exam']) && $examData['questions_per_exam'] > 0) {
                                $examCreateData['questions_per_exam'] = $examData['questions_per_exam'];
                            }

                            $exam = exams::create($examCreateData);
                            $stats['exams']++;
                            $this->command->info("    - Created exam: {$exam->title}");
                        }
                    }
                }
            }

            DB::commit();

            $this->command->info("\n=== Import Summary ===");
            $this->command->info("Universities: {$stats['universities']}");
            $this->command->info("Subjects: {$stats['subjects']}");
            $this->command->info("Exams: {$stats['exams']}");
            $this->command->info("Universities import completed successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Import failed: ' . $e->getMessage());
            $this->command->error('Line: ' . $e->getLine());
            $this->command->error('File: ' . $e->getFile());
            throw $e;
        }
    }

    private function createDefaultCategories(): array
    {
        $categoriesData = [
            'Engineering' => ['icon' => '⚙️', 'color' => '#F59E0B'],
            'Science' => ['icon' => '🔬', 'color' => '#10B981'],
            'Mathematics' => ['icon' => '📐', 'color' => '#3B82F6'],
            'Medical' => ['icon' => '🏥', 'color' => '#EF4444'],
            'Business' => ['icon' => '💼', 'color' => '#8B5CF6'],
            'Languages' => ['icon' => '🗣️', 'color' => '#EC4899'],
            'Computer Science' => ['icon' => '💻', 'color' => '#06B6D4'],
            'Social Sciences' => ['icon' => '📚', 'color' => '#F97316'],
            'Law' => ['icon' => '⚖️', 'color' => '#6366F1'],
            'General' => ['icon' => '📖', 'color' => '#6B7280'],
        ];

        $categories = [];

        foreach ($categoriesData as $name => $data) {
            $category = categories::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $name . ' related subjects and exams',
                    'icon' => $data['icon'],
                    'color' => $data['color'],
                    'is_active' => true,
                    'sort_order' => count($categories),
                ]
            );
            
            $categories[$name] = $category->id;
        }

        return $categories;
    }

    private function getCategoryId(string $subjectName, array $categories): int
    {
        $subjectLower = strtolower($subjectName);

        // Engineering subjects
        if (str_contains($subjectLower, 'engineering') || 
            str_contains($subjectLower, 'electronics') ||
            str_contains($subjectLower, 'civil')) {
            return $categories['Engineering'];
        }

        // Science subjects
        if (str_contains($subjectLower, 'physics') || 
            str_contains($subjectLower, 'chemistry') ||
            str_contains($subjectLower, 'biology')) {
            return $categories['Science'];
        }

        // Mathematics
        if (str_contains($subjectLower, 'math') || 
            str_contains($subjectLower, 'calculus') ||
            str_contains($subjectLower, 'algebra') ||
            str_contains($subjectLower, 'statistics') ||
            str_contains($subjectLower, 'probability')) {
            return $categories['Mathematics'];
        }

        // Medical
        if (str_contains($subjectLower, 'medicine') || 
            str_contains($subjectLower, 'med') ||
            str_contains($subjectLower, 'anatomy')) {
            return $categories['Medical'];
        }

        // Business
        if (str_contains($subjectLower, 'business') || 
            str_contains($subjectLower, 'economics') ||
            str_contains($subjectLower, 'management')) {
            return $categories['Business'];
        }

        // Languages
        if (str_contains($subjectLower, 'english') || 
            str_contains($subjectLower, 'korean') ||
            str_contains($subjectLower, 'language')) {
            return $categories['Languages'];
        }

        // Computer Science
        if (str_contains($subjectLower, 'computer') || 
            str_contains($subjectLower, 'data') ||
            str_contains($subjectLower, 'artificial intelligence') ||
            str_contains($subjectLower, 'algorithm')) {
            return $categories['Computer Science'];
        }

        // Social Sciences
        if (str_contains($subjectLower, 'social') || 
            str_contains($subjectLower, 'history')) {
            return $categories['Social Sciences'];
        }

        // Law
        if (str_contains($subjectLower, 'law')) {
            return $categories['Law'];
        }

        // Default to General
        return $categories['General'];
    }

    private function determineLevel(string $code): string
    {
        // Extract number from code (e.g., MATH101 -> 101)
        preg_match('/\d+/', $code, $matches);
        
        if (!empty($matches)) {
            $number = (int)$matches[0];
            
            if ($number < 200) {
                return 'basic';
            } elseif ($number < 300) {
                return 'intermediate';
            } else {
                return 'advanced';
            }
        }

        return 'basic'; // Default
    }

    private function generateDescription(array $examData): string
    {
        $description = "Exam Type: " . ($examData['type'] ?? 'MCQ') . "\n";
        $description .= "Duration: " . ($examData['duration_minutes'] ?? 120) . " minutes\n";
        $description .= "Total Marks: " . ($examData['total_marks'] ?? 100) . "\n";
        
        if (isset($examData['topics']) && is_array($examData['topics'])) {
            $description .= "Topics: " . implode(', ', $examData['topics']) . "\n";
        }
        
        if (isset($examData['exam_date'])) {
            $description .= "Scheduled Date: " . $examData['exam_date'];
        }

        return $description;
    }
}