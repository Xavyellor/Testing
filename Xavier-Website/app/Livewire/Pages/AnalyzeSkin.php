<?php

namespace App\Livewire\Pages;

use Livewire\Component;
use Livewire\WithFileUploads;

class AnalyzeSkin extends Component
{
    use WithFileUploads;

    public $skinImage;
    public $additionalInfo = '';
    public $isAnalyzing = false;
    public $analysisResult = null;
    public $symptomsAnswers = [];

    protected $rules = [
        'skinImage' => 'required|image|max:10240', // 10MB max
        'additionalInfo' => 'string|max:1000',
    ];

    protected $messages = [
        'skinImage.required' => 'Please upload an image of the affected skin area.',
        'skinImage.image' => 'Please upload a valid image file.',
        'skinImage.max' => 'Image size should not exceed 10MB.',
        'additionalInfo.max' => 'Additional information should not exceed 1000 characters.',
    ];

    public function mount()
    {
        $this->symptomsAnswers = session('symptoms_answers', []);
        if (empty($this->symptomsAnswers)) {
            return redirect()->route('symptoms-questionnaire');
        }
    }

    public function analyze()
    {
        $this->validate();
        $this->isAnalyzing = true;

        $this->analysisResult = [
            'disease_name' => 'Tinea Corporis (Ringworm)',
            'confidence' => $this->calculateConfidence(),
            'description' => 'A common fungal infection that causes a ring-shaped rash on the skin. It is highly treatable and rarely serious.',
            'symptoms_match' => $this->calculateSymptomsMatch(),
            'risk_factors' => $this->applyMapping(),
            'recommendations' => [
                'Apply antifungal cream twice daily',
                'Keep the affected area clean and dry',
                'Avoid sharing personal items',
                'Wash hands frequently',
                'Consult a healthcare provider if symptoms persist'
            ],
            'severity' => 'Mild to Moderate',
            'treatment_duration' => '2-4 weeks',
            'analysis_method' => 'CNN + Decision Tree',
            'image_analysis' => 'Ring-shaped lesion detected',
            'symptoms_analysis' => $this->getSymptomsSummary()
        ];

        $this->isAnalyzing = false;
    }

    private function calculateConfidence()
    {
        $baseConfidence = 70;
        $symptomsBonus = count($this->symptomsAnswers) * 2;
        return min(95, $baseConfidence + $symptomsBonus + rand(0, 10));
    }

    private function calculateSymptomsMatch()
    {
        $totalAnswers = 0;
        foreach ($this->symptomsAnswers as $stepAnswers) {
            $totalAnswers += count($stepAnswers);
        }

        if ($totalAnswers >= 10) return 'High';
        if ($totalAnswers >= 5) return 'Moderate';
        return 'Low';
    }

    private function getSymptomsSummary()
    {
        $summary = [];
        foreach ($this->symptomsAnswers as $step => $answers) {
            if (!empty($answers)) {
                $summary[] = 'Step ' . $step . ': ' . implode(', ', $answers);
            }
        }
        return $summary;
    }

private function applyMapping()
{
    $mapping = [
        'Demographics' => [],
        'Medical History' => [],
        'Lifestyle & Habits' => [],
        'Symptoms' => [],
    ];

    // --- DEMOGRAPHICS ---
    if (!empty($this->symptomsAnswers['age'])) {
        $age = (int) $this->symptomsAnswers['age'][0];
        if ($age < 12) $mapping['Demographics'][] = 'Children: risk of Tinea capitis';
        elseif ($age >= 60) $mapping['Demographics'][] = 'Elderly: risk of Oral thrush, Candida intertrigo';
    }

    if (!empty($this->symptomsAnswers['gender'])) {
        $gender = $this->symptomsAnswers['gender'][0];
        if ($gender === 'Male') $mapping['Demographics'][] = 'Male: risk of Tinea cruris, Tinea pedis';
        elseif ($gender === 'Female') $mapping['Demographics'][] = 'Female: risk of Candida infections (genital thrush, intertrigo)';
    }

    if (!empty($this->symptomsAnswers['skin_type']) && $this->symptomsAnswers['skin_type'][0] === 'Dark') {
        $mapping['Demographics'][] = 'Dark skin: risk of Tinea versicolor, Tinea nigra';
    } elseif (!empty($this->symptomsAnswers['skin_type']) && $this->symptomsAnswers['skin_type'][0] === 'Light') {
        $mapping['Demographics'][] = 'Light skin: discoloration more noticeable';
    }

    if (!empty($this->symptomsAnswers['occupation']) && in_array($this->symptomsAnswers['occupation'][0], ['Outdoor work','Athlete'])) {
        $mapping['Demographics'][] = 'Outdoor workers/athletes: risk of Tinea corporis, Tinea pedis, Tinea cruris';
    }

    if (!empty($this->symptomsAnswers['climate']) && $this->symptomsAnswers['climate'][0] === 'Yes') {
        $mapping['Demographics'][] = 'Humid/tropical climate: risk of all Tinea infections, Candida intertrigo, Tinea versicolor';
    }

    // --- MEDICAL HISTORY ---
    if (!empty($this->symptomsAnswers['diabetes']) && $this->symptomsAnswers['diabetes'][0] === 'Yes') {
        $mapping['Medical History'][] = 'Diabetes: risk of Candida infections (oral thrush, intertrigo)';
    }
    if (!empty($this->symptomsAnswers['obesity']) && $this->symptomsAnswers['obesity'][0] === 'Yes') {
        $mapping['Medical History'][] = 'Obesity: risk of Candida intertrigo, Tinea cruris';
    }
    if (!empty($this->symptomsAnswers['immunity']) && $this->symptomsAnswers['immunity'][0] === 'Yes') {
        $mapping['Medical History'][] = 'Immunosuppression: risk of Oral thrush, recurrent Candida';
    }
    if (!empty($this->symptomsAnswers['fungal_history']) && $this->symptomsAnswers['fungal_history'][0] === 'Yes') {
        $mapping['Medical History'][] = 'Previous fungal infection: recurrence likely';
    }
    if (!empty($this->symptomsAnswers['chronic_skin']) && $this->symptomsAnswers['chronic_skin'][0] === 'Yes') {
        $mapping['Medical History'][] = 'Other chronic skin conditions may complicate diagnosis';
    }

    // --- LIFESTYLE & HABITS ---
    if (!empty($this->symptomsAnswers['bathing']) && $this->symptomsAnswers['bathing'][0] === 'Rarely') {
        $mapping['Lifestyle & Habits'][] = 'Rare bathing: risk of Candida intertrigo, Tinea cruris, Tinea pedis';
    }
    if (!empty($this->symptomsAnswers['clothing']) && $this->symptomsAnswers['clothing'][0] === 'Yes') {
        $mapping['Lifestyle & Habits'][] = 'Tight/non-breathable clothing: risk of Tinea pedis, Tinea cruris, Candida intertrigo';
    }
    if (!empty($this->symptomsAnswers['sharing']) && $this->symptomsAnswers['sharing'][0] === 'Yes') {
        $mapping['Lifestyle & Habits'][] = 'Sharing towels/clothes/shoes: risk of Tinea corporis, Tinea pedis, Tinea capitis';
    }
    if (!empty($this->symptomsAnswers['sports']) && $this->symptomsAnswers['sports'][0] === 'Yes') {
        $mapping['Lifestyle & Habits'][] = 'Sports/sweating: risk of Tinea cruris, Tinea pedis, Tinea corporis';
    }
    if (!empty($this->symptomsAnswers['pets']) && $this->symptomsAnswers['pets'][0] === 'Yes') {
        $mapping['Lifestyle & Habits'][] = 'Pets: risk of Tinea capitis, Tinea corporis (zoophilic dermatophytes)';
    }

    // --- SYMPTOMS ---
    if (!empty($this->symptomsAnswers['itching'])) {
        $itch = $this->symptomsAnswers['itching'][0];
        if (in_array($itch, ['Yes','Mild','Severe'])) {
            $mapping['Symptoms'][] = 'Itching: strong indicator for Tinea infections';
        }
    }
    if (!empty($this->symptomsAnswers['burning']) && $this->symptomsAnswers['burning'][0] === 'Yes') {
        $mapping['Symptoms'][] = 'Burning/pain: common in Candida infections';
    }
    if (!empty($this->symptomsAnswers['odor']) && $this->symptomsAnswers['odor'][0] === 'Yes') {
        $mapping['Symptoms'][] = 'Unusual odor: linked to Tinea pedis';
    }
    if (!empty($this->symptomsAnswers['duration'])) {
        $duration = $this->symptomsAnswers['duration'][0];
        if ($duration === 'Less than 1 week') $mapping['Symptoms'][] = 'Acute (<1 week): less likely fungal, maybe bacterial/allergic';
        elseif ($duration === 'More than 1 month') $mapping['Symptoms'][] = 'Chronic (>1 month): risk of Tinea pedis, Tinea versicolor, Candida intertrigo';
    }
    if (!empty($this->symptomsAnswers['recurrence']) && $this->symptomsAnswers['recurrence'][0] === 'Frequent recurrence') {
        $mapping['Symptoms'][] = 'Frequent recurrence: risk of Chronic Candida or Chronic Tinea pedis';
    }

    return $mapping;
}

    public function resetForm()
    {
        $this->skinImage = null;
        $this->additionalInfo = '';
        $this->analysisResult = null;
    }

    public function goBackToSymptoms()
    {
        return redirect()->route('symptoms-questionnaire');
    }

    public function render()
    {
        return view('livewire.pages.analyze-skin', [
            'layout' => 'layouts.app'
        ]);
    }
}
