<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Assessment Result</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">
  <header class="bg-gradient-to-r from-teal-400 to-cyan-500 text-white py-3">
    <div class="max-w-3xl mx-auto px-4">
      <div class="font-bold">XAVIER</div>
    </div>
  </header>

  <main class="max-w-3xl mx-auto bg-white p-6 mt-8 rounded shadow">
    <h2 class="text-xl font-bold mb-2">Preliminary Assessment</h2>
    <p class="text-sm text-gray-600 mb-4">This is a probabilistic assessment (not a diagnosis). Consult a dermatologist for confirmation.</p>

    <div class="border p-4 rounded mb-4">
      <h3 class="font-semibold">Top prediction</h3>
      <div class="mt-2">
        <div class="text-lg font-bold capitalize">{{ str_replace('_',' ',$pred_class) }}</div>
        <div class="text-sm text-gray-600">Confidence: {{ round($pred_prob * 100, 1) }}%</div>
      </div>
    </div>

    <div class="mb-4">
      <h3 class="font-semibold mb-2">All class probabilities</h3>
      <table class="w-full text-sm">
        <thead class="text-left text-gray-600">
          <tr><th>Class</th><th>Probability</th></tr>
        </thead>
        <tbody>
        @foreach($probs as $k => $p)
          <tr class="border-t">
            <td class="py-2 capitalize">{{ str_replace('_',' ',$k) }}</td>
            <td class="py-2">{{ round($p * 100, 2) }}%</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>

    <div>
      <h3 class="font-semibold">Your answers</h3>
      <pre class="bg-gray-100 p-3 rounded text-xs">{{ json_encode($answers, JSON_PRETTY_PRINT) }}</pre>
    </div>

    <div class="mt-4">
      <a href="{{ route('questionnaire.form') }}" class="inline-block bg-cyan-600 text-white px-4 py-2 rounded hover:bg-cyan-700">Back</a>
    </div>
  </main>

  <footer class="max-w-3xl mx-auto text-center text-xs text-gray-500 mt-6 mb-6">
    XAVIER · 2025
  </footer>
</body>
</html>
