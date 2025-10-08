<?php

namespace App\Livewire\Pages;

use Livewire\Component;

class SymptomsQuestionnaire extends Component
{
    public $currentStep = 1;
    public $totalSteps = 20;
    public $answers = [];
    public $isCompleted = false;

    // Diseases to score
    public $scores = [
        'Tinea Corporis' => 0,
        'Tinea Capitis' => 0,
        'Tinea Pedis' => 0,
        'Tinea Cruris' => 0,
        'Tinea Nigra' => 0,
        'Onychomycosis' => 0,
        'Pityriasis Versicolor' => 0,
        'Oral Candidiasis' => 0,
    ];

    // Questions with scoring rules
    protected $questions = [
        // === Demographics ===
        1 => [
            'question' => 'What is your age?',
            'type' => 'single',
            'options' => [
                '0–12 years (Child)',
                '13–19 years (Teen)',
                '20–59 years (Adult)',
                '60+ years (Elderly)'
            ],
            'scoring' => [
                '0–12 years (Child)' => ['Tinea Capitis' => 2],
                '13–19 years (Teen)' => ['Tinea Corporis' => 1],
                '20–59 years (Adult)' => ['Tinea Cruris' => 1],
                '60+ years (Elderly)' => ['Onychomycosis' => 2, 'Oral Candidiasis' => 1],
            ]
        ],
        2 => [
            'question' => 'What is your sex assigned at birth?',
            'type' => 'single',
            'options' => ['Male', 'Female'],
            'scoring' => [] // no effect yet
        ],
        3 => [
            'question' => 'Do you spend a lot of time outdoors?',
            'type' => 'single',
            'options' => ['Yes','No'],
            'scoring' => [
                'Yes' => ['Tinea Corporis' => 1, 'Tinea Nigra' => 1]
            ]
        ],
        4 => [
            'question' => 'Do you live in a humid/tropical climate?',
            'type' => 'single',
            'options' => ['Yes', 'No'],
            'scoring' => [
                'Yes' => ['Pityriasis Versicolor' => 2, 'Tinea Cruris' => 1]
            ]
        ],

        // === Medical History ===
        5 => [
            'question' => 'Do you have diabetes?',
            'type' => 'single',
            'options' => ['Yes', 'No'],
            'scoring' => [
                'Yes' => ['Onychomycosis' => 2, 'Oral Candidiasis' => 2]
            ]
        ],
        6 => [
            'question' => 'What is your body weight (in kg)?',
            'type' => 'input',
            'scoring' => [] // handled in BMI logic
        ],
        7 => [
            'question' => 'Do you have a weakened immune system?',
            'type' => 'single',
            'options' => ['Yes', 'No'],
            'scoring' => [
                'Yes' => ['Oral Candidiasis' => 3, 'Onychomycosis' => 1]
            ]
        ],
        8 => [
            'question' => 'What is your height (in cm)?',
            'type' => 'input',
            'scoring' => [] // handled in BMI logic
        ],
        9 => [
            'question' => 'Have you had a fungal infection before?',
            'type' => 'single',
            'options' => ['Yes', 'No', 'Unsure'],
            'scoring' => [
                'Yes' => ['Tinea Corporis' => 1, 'Tinea Pedis' => 1],
                'Unsure' => ['Pityriasis Versicolor' => 1]
            ]
        ],
        10 => [
            'question' => 'Do you have other chronic skin conditions?',
            'type' => 'multiple',
            'options' => ['Eczema', 'Psoriasis', 'Other'],
            'scoring' => [
                'Eczema' => ['Tinea Corporis' => 1],
                'Psoriasis' => ['Tinea Nigra' => 1],
                'Other' => ['Pityriasis Versicolor' => 1]
            ]
        ],

        // === Lifestyle & Habits ===
        11 => [
            'question' => 'How often do you bathe or shower?',
            'type' => 'single',
            'options' => ['Daily', 'Every other day', 'Rarely'],
            'scoring' => [
                'Rarely' => ['Tinea Cruris' => 2, 'Tinea Pedis' => 2]
            ]
        ],
        12 => [
            'question' => 'Do you frequently wear tight or non-breathable clothing/shoes?',
            'type' => 'single',
            'options' => ['Yes', 'No'],
            'scoring' => [
                'Yes' => ['Tinea Cruris' => 2, 'Tinea Pedis' => 2]
            ]
        ],
        13 => [
            'question' => 'Do you share towels, clothes, or shoes with others?',
            'type' => 'single',
            'options' => ['Yes', 'No'],
            'scoring' => [
                'Yes' => ['Tinea Corporis' => 2, 'Tinea Capitis' => 2]
            ]
        ],
        14 => [
            'question' => 'Do you regularly engage in sports or physical activity that causes sweating?',
            'type' => 'single',
            'options' => ['Yes', 'No'],
            'scoring' => [
                'Yes' => ['Tinea Cruris' => 1, 'Tinea Pedis' => 2]
            ]
        ],
        15 => [
            'question' => 'Do you have pets at home?',
            'type' => 'single',
            'options' => ['Yes', 'No'],
            'scoring' => [
                'Yes' => ['Tinea Corporis' => 1, 'Tinea Capitis' => 2]
            ]
        ],

        // === Symptoms ===
        16 => [
            'question' => 'Are you experiencing itching in the affected area?',
            'type' => 'single',
            'options' => ['No', 'Mild', 'Severe'],
            'scoring' => [
                'Mild' => ['Tinea Corporis' => 1],
                'Severe' => ['Tinea Corporis' => 2, 'Tinea Cruris' => 1]
            ]
        ],
        17 => [
            'question' => 'Are you experiencing burning sensation or pain?',
            'type' => 'single',
            'options' => ['Yes', 'No'],
            'scoring' => [
                'Yes' => ['Tinea Pedis' => 2, 'Tinea Cruris' => 1]
            ]
        ],
        18 => [
            'question' => 'Do you notice any unusual odor (especially on feet or groin)?',
            'type' => 'single',
            'options' => ['Yes', 'No'],
            'scoring' => [
                'Yes' => ['Tinea Pedis' => 3, 'Tinea Cruris' => 1]
            ]
        ],
        19 => [
            'question' => 'How long have you had these symptoms?',
            'type' => 'single',
            'options' => ['Less than 1 week', '1–4 weeks', 'More than 1 month'],
            'scoring' => [
                '1–4 weeks' => ['Tinea Corporis' => 1],
                'More than 1 month' => ['Onychomycosis' => 2, 'Pityriasis Versicolor' => 1]
            ]
        ],
        20 => [
            'question' => 'Have these symptoms recurred before?',
            'type' => 'single',
            'options' => ['First time', 'Occasional recurrence', 'Frequent recurrence'],
            'scoring' => [
                'Occasional recurrence' => ['Tinea Corporis' => 1],
                'Frequent recurrence' => ['Onychomycosis' => 2, 'Tinea Pedis' => 1]
            ]
        ],
    ];

    public function mount()
    {
            $this->answers = [];

        foreach (range(1, $this->totalSteps) as $step) {
             $this->answers[$step] = null; // start with null for all
        }
    }

    public function nextStep()
    {
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function selectAnswer($step, $answer)
    {
        $currentAnswers = $this->answers[$step] ?? [];

        if ($this->questions[$step]['type'] === 'single') {
            $this->answers[$step] = [$answer];
        } else {
            if (in_array($answer, $currentAnswers)) {
                $this->answers[$step] = array_diff($currentAnswers, [$answer]);
            } else {
                $this->answers[$step][] = $answer;
            }
        }

        $this->updateScores();
    }

    public function isAnswerSelected($step, $answer)
    {
        return in_array($answer, $this->answers[$step] ?? []);
    }

public function canProceed()
{
    $question = $this->questions[$this->currentStep] ?? null;
    $answer = $this->answers[$this->currentStep] ?? null;

    if (!$question) return false;

    if ($question['type'] === 'input') {
        return $answer !== null && $answer !== '';
}

    return !empty($answer);
}
    public function completeQuestionnaire()
    {
        if ($this->canProceed()) {
            $this->isCompleted = true;
            session(['symptoms_answers' => $this->answers, 'symptoms_scores' => $this->scores]);
            return redirect()->route('analyze-skin');
        }
    }

    public function updateScores()
{
    // Reset scores
    foreach ($this->scores as $disease => $score) {
        $this->scores[$disease] = 0;
    }

    // Apply simple scoring rules
    foreach ($this->answers as $step => $givenAnswers) {
        $question = $this->questions[$step] ?? null;
        if (!$question || empty($givenAnswers)) continue;

        // Normalize scalars into arrays so foreach won't break
        if (!is_array($givenAnswers)) {
            $givenAnswers = [$givenAnswers];
        }

        foreach ($givenAnswers as $answer) {
            if (isset($question['scoring'][$answer])) {
                foreach ($question['scoring'][$answer] as $disease => $points) {
                    $this->scores[$disease] += $points;
                }
            }
        }
    }

        // apply BMI separately
        $this->applyBmiScoring();
    }

    private function applyBmiScoring()
    {
        $ageGroup = $this->answers[1][0] ?? null;
        $weight = $this->answers[6] ?? null;
        $height = $this->answers[8] ?? null;

        if (!$weight || !$height) return;

        $bmi = $weight / pow(($height / 100), 2);

        if ($ageGroup === '0–12 years (Child)' && $bmi > 25) {
            $this->scores['Tinea Cruris'] += 1;
            $this->scores['Tinea Pedis'] += 1;
        } elseif ($ageGroup === '13–19 years (Teen)' && $bmi > 25) {
            $this->scores['Tinea Cruris'] += 2;
            $this->scores['Tinea Pedis'] += 1;
        } elseif ($ageGroup === '20–59 years (Adult)') {
            if ($bmi > 25) {
                $this->scores['Tinea Cruris'] += 3;
                $this->scores['Tinea Pedis'] += 2;
            }
            if ($bmi < 18.5) {
                $this->scores['Oral Candidiasis'] += 2;
            }
        } elseif ($ageGroup === '60+ years (Elderly)') {
            if ($bmi > 25) {
                $this->scores['Tinea Cruris'] += 2;
                $this->scores['Tinea Pedis'] += 2;
            }
            if ($bmi < 18.5) {
                $this->scores['Oral Candidiasis'] += 3;
            }
        }
    }

    public function getProgressPercentage()
    {
        return ($this->currentStep / $this->totalSteps) * 100;
    }

    public function getCurrentQuestion()
    {
        return $this->questions[$this->currentStep] ?? null;
    }

    public function render()
    {
        return view('livewire.pages.symptoms-questionnaire', [
            'layout' => 'layouts.app'
        ]);
    }
}
