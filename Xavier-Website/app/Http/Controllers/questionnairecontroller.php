<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuestionnaireController extends Controller
{
    public function showForm()
    {
        return view('questionnaire');
    }

    public function submitForm(Request $request)
    {
        $data = $request->validate([
            'age' => 'required|integer|min:0|max:120',
            'gender' => 'required|string',
            'skin_color' => 'required|string',
            'occupation' => 'required|string',
            'humid' => 'required|in:Yes,No',
            'diabetes' => 'required|in:Yes,No',
            'obesity' => 'required|in:Yes,No',
            'immuno' => 'required|in:Yes,No',
            'prev_fungal' => 'required|in:Yes,No,Unsure',
            'chronic_skin' => 'required|in:Yes,No',
            'bathing' => 'required|in:Daily,Every other day,Rarely',
            'tight_clothes' => 'required|in:Yes,No',
            'share_items' => 'required|in:Yes,No',
            'sports' => 'required|in:Yes,No',
            'pets' => 'required|in:Yes,No',
            'itching' => 'required|in:None,Moderate,Severe',
            'burning' => 'required|in:None,Moderate,Severe',
            'odor' => 'required|in:Yes,No',
            'duration' => 'required|in:<1 week,1-4 weeks,>1 month',
            'recurrence' => 'required|in:First time,Occasional,Frequent',
            'image' => 'nullable|image|max:4096',
        ]);

        // Setup disease score array
        $scores = [
            'tinea_capitis' => 0.0,
            'tinea_corporis' => 0.0,
            'tinea_cruris' => 0.0,
            'tinea_pedis' => 0.0,
            'candida_intertrigo' => 0.0,
            'tinea_versicolor' => 0.0,
            'tinea_nigra' => 0.0,
            'oral_thrush' => 0.0,
        ];

        // Helper to add
        $add = function($key, $val) use (&$scores) { $scores[$key] += $val; };

        // 1. Age
        $age = (int)$data['age'];
        if ($age <= 12) {
            $add('tinea_capitis', 1.2);
        }
        if ($age >= 60) {
            $add('oral_thrush', 1.0);
            $add('candida_intertrigo', 0.5);
        }

        // 2. Gender
        if ($data['gender'] === 'Male') {
            $add('tinea_cruris', 0.6);
            $add('tinea_pedis', 0.4);
        } else if ($data['gender'] === 'Female') {
            $add('candida_intertrigo', 0.7);
            $add('oral_thrush', 0.3);
        }

        // 3. Skin color
        if ($data['skin_color'] === 'Dark') {
            $add('tinea_versicolor', 0.6);
            $add('tinea_nigra', 0.8);
        }

        // 4. Occupation
        if (in_array($data['occupation'], ['Outdoor work','Athlete'])) {
            $add('tinea_corporis', 0.6);
            $add('tinea_pedis', 0.5);
            $add('tinea_cruris', 0.5);
        }

        // 5. Humid environment
        if ($data['humid'] === 'Yes') {
            foreach ($scores as $k => $v) $add($k, 0.5);
        }

        // 6. Diabetes
        if ($data['diabetes'] === 'Yes') {
            $add('candida_intertrigo', 1.0);
            $add('oral_thrush', 0.6);
        }

        // 7. Obesity
        if ($data['obesity'] === 'Yes') {
            $add('candida_intertrigo', 0.8);
            $add('tinea_cruris', 0.5);
        }

        // 8. Immunosuppression
        if ($data['immuno'] === 'Yes') {
            $add('oral_thrush', 1.0);
            $add('candida_intertrigo', 0.8);
        }

        // 9. Previous fungal infection
        if ($data['prev_fungal'] === 'Yes') {
            foreach ($scores as $k => $v) $add($k, 0.4);
        } elseif ($data['prev_fungal'] === 'Unsure') {
            foreach ($scores as $k => $v) $add($k, 0.15);
        }

        // 10. Chronic skin conditions - lowers confidence (we subtract a small value)
        if ($data['chronic_skin'] === 'Yes') {
            foreach ($scores as $k => $v) $add($k, -0.15);
        }

        // 11. Bathing frequency
        if ($data['bathing'] === 'Rarely') {
            $add('candida_intertrigo', 0.5);
            $add('tinea_pedis', 0.4);
        }

        // 12. Tight clothing/shoes
        if ($data['tight_clothes'] === 'Yes') {
            $add('tinea_pedis', 0.6);
            $add('tinea_cruris', 0.8);
            $add('candida_intertrigo', 0.4);
        }

        // 13. Sharing towels/clothes/shoes
        if ($data['share_items'] === 'Yes') {
            $add('tinea_corporis', 0.7);
            $add('tinea_pedis', 0.5);
            $add('tinea_capitis', 0.7);
        }

        // 14. Sports / sweating
        if ($data['sports'] === 'Yes') {
            $add('tinea_cruris', 0.6);
            $add('tinea_pedis', 0.7);
            $add('tinea_corporis', 0.4);
        }

        // 15. Pets
        if ($data['pets'] === 'Yes') {
            $add('tinea_capitis', 0.8);
            $add('tinea_corporis', 0.6);
        }

        // 16. Itching severity
        if ($data['itching'] === 'Severe') {
            foreach (['tinea_capitis','tinea_corporis','tinea_cruris','tinea_pedis'] as $k) $add($k, 0.9);
        } elseif ($data['itching'] === 'Moderate') {
            foreach (['tinea_capitis','tinea_corporis','tinea_cruris','tinea_pedis'] as $k) $add($k, 0.5);
        }

        // 17. Burning sensation / pain
        if ($data['burning'] === 'Severe') {
            $add('candida_intertrigo', 0.9);
            $add('oral_thrush', 0.7);
        } elseif ($data['burning'] === 'Moderate') {
            $add('candida_intertrigo', 0.5);
            $add('oral_thrush', 0.3);
        }

        // 18. Odor
        if ($data['odor'] === 'Yes') {
            $add('tinea_pedis', 1.0);
        }

        // 19. Duration
        if ($data['duration'] === '>1 month') {
            $add('tinea_pedis', 0.5);
            $add('tinea_versicolor', 0.6);
            $add('candida_intertrigo', 0.5);
        } elseif ($data['duration'] === '1-4 weeks') {
            // small boosts
            $add('tinea_corporis', 0.2);
            $add('tinea_pedis', 0.2);
        }

        // 20. Recurrence
        if ($data['recurrence'] === 'Frequent') {
            $add('candida_intertrigo', 1.0);
            $add('tinea_pedis', 0.7);
        } elseif ($data['recurrence'] === 'Occasional') {
            $add('candida_intertrigo', 0.4);
            $add('tinea_pedis', 0.3);
        }

        // Ensure scores are non-negative
        foreach ($scores as $k => $v) if ($v < 0) $scores[$k] = 0.0;

        // Normalize to probabilities
        $total = array_sum($scores);
        if ($total <= 0.0) {
            // no signals → low confidence uniform fallback
            $probs = [];
            $n = count($scores);
            foreach ($scores as $k => $v) $probs[$k] = 1.0 / $n;
        } else {
            $probs = [];
            foreach ($scores as $k => $v) $probs[$k] = round($v / $total, 4); // four decimals
        }

        // Find top prediction
        arsort($probs);
        $pred_class = array_key_first($probs);
        $pred_prob = $probs[$pred_class];

        // (Optional) Save response to DB here if you added a model/table

        return view('results', [
            'probs' => $probs,
            'pred_class' => $pred_class,
            'pred_prob' => $pred_prob,
            'answers' => $data
        ]);
    }
}
