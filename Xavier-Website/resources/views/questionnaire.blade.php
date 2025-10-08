<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Skin Questionnaire - XAVIER</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

  <header class="bg-gradient-to-r from-teal-400 to-cyan-500 text-white py-3">
    <div class="max-w-4xl mx-auto px-4 flex justify-between items-center">
      <div class="text-lg font-bold">XAVIER</div>
      <nav class="space-x-6">
        <a href="#" class="hover:underline">About us</a>
        <a href="#" class="hover:underline">Thesis paper</a>
        <a href="#" class="hover:underline">Terms & Condition</a>
      </nav>
    </div>
  </header>

  <main class="max-w-3xl mx-auto bg-white mt-8 p-6 rounded-md shadow">
    <h1 class="text-center text-2xl font-bold">Tell us about your skin</h1>
    <p class="text-sm text-center text-gray-600 mb-6">Choose responses that best describe your experience over the past week.</p>

    <form action="{{ route('questionnaire.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf

      <!-- SECTION A: Demographics -->
      <div class="border-l-4 border-cyan-300 pl-3">
        <h2 class="font-semibold">Section A — Demographics</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
          <div>
            <label class="block text-sm font-medium">Age</label>
            <input type="number" name="age" required class="mt-1 block w-full border rounded p-2" value="{{ old('age') }}">
          </div>
          <div>
            <label class="block text-sm font-medium">Gender</label>
            <select name="gender" class="mt-1 block w-full border rounded p-2">
              <option>Male</option><option>Female</option><option>Other</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium">Skin color / type</label>
            <select name="skin_color" class="mt-1 block w-full border rounded p-2">
              <option>Light</option><option>Medium</option><option>Dark</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium">Occupation</label>
            <select name="occupation" class="mt-1 block w-full border rounded p-2">
              <option>Indoor work</option>
              <option>Outdoor work</option>
              <option>Athlete</option>
              <option>Other</option>
            </select>
          </div>

          <div class="md:col-span-2">
            <label class="block text-sm font-medium">Do you live in a humid/tropical climate?</label>
            <div class="mt-1 flex gap-4">
              <label><input type="radio" name="humid" value="Yes" checked> Yes</label>
              <label><input type="radio" name="humid" value="No"> No</label>
            </div>
          </div>
        </div>
      </div>

      <!-- SECTION B: Medical History -->
      <div class="border-l-4 border-cyan-300 pl-3">
        <h2 class="font-semibold">Section B — Medical history</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-3">
          <div>
            <label class="block text-sm">Diabetes</label>
            <select name="diabetes" class="mt-1 block w-full border rounded p-2">
              <option>Yes</option><option selected>No</option>
            </select>
          </div>
          <div>
            <label class="block text-sm">Obesity / Overweight</label>
            <select name="obesity" class="mt-1 block w-full border rounded p-2">
              <option>Yes</option><option selected>No</option>
            </select>
          </div>
          <div>
            <label class="block text-sm">Weakened immune system</label>
            <select name="immuno" class="mt-1 block w-full border rounded p-2">
              <option>Yes</option><option selected>No</option>
            </select>
          </div>

          <div class="md:col-span-3">
            <label class="block text-sm">Have you had a fungal infection before?</label>
            <select name="prev_fungal" class="mt-1 block w-full border rounded p-2">
              <option>Yes</option><option selected>No</option><option>Unsure</option>
            </select>
          </div>

          <div class="md:col-span-3">
            <label class="block text-sm">Do you have other chronic skin conditions (eczema, psoriasis)?</label>
            <select name="chronic_skin" class="mt-1 block w-full border rounded p-2">
              <option selected>No</option><option>Yes</option>
            </select>
          </div>
        </div>
      </div>

      <!-- SECTION C: Lifestyle & Habits -->
      <div class="border-l-4 border-cyan-300 pl-3">
        <h2 class="font-semibold">Section C — Lifestyle & habits</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-3">
          <div>
            <label class="block text-sm">Bathing frequency</label>
            <select name="bathing" class="mt-1 block w-full border rounded p-2">
              <option selected>Daily</option><option>Every other day</option><option>Rarely</option>
            </select>
          </div>

          <div>
            <label class="block text-sm">Do you frequently wear tight/non-breathable clothing or shoes?</label>
            <select name="tight_clothes" class="mt-1 block w-full border rounded p-2">
              <option>No</option><option>Yes</option>
            </select>
          </div>

          <div>
            <label class="block text-sm">Do you share towels, clothes, or shoes?</label>
            <select name="share_items" class="mt-1 block w-full border rounded p-2">
              <option>No</option><option>Yes</option>
            </select>
          </div>

          <div>
            <label class="block text-sm">Do you regularly play sports or sweat heavily?</label>
            <select name="sports" class="mt-1 block w-full border rounded p-2">
              <option>No</option><option>Yes</option>
            </select>
          </div>

          <div>
            <label class="block text-sm">Do you have pets at home?</label>
            <select name="pets" class="mt-1 block w-full border rounded p-2">
              <option>No</option><option>Yes</option>
            </select>
          </div>
        </div>
      </div>

      <!-- SECTION D: Symptoms -->
      <div class="border-l-4 border-cyan-300 pl-3">
        <h2 class="font-semibold">Section D — Symptoms</h2>

        <div class="space-y-3 mt-3">
          <div>
            <label class="block text-sm font-medium">How would you describe the level of itching?</label>
            <div class="mt-1 flex gap-6">
              <label><input type="radio" name="itching" value="None" checked> None</label>
              <label><input type="radio" name="itching" value="Moderate"> Moderate</label>
              <label><input type="radio" name="itching" value="Severe"> Severe</label>
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium">Do you feel any burning or stinging?</label>
            <div class="mt-1 flex gap-6">
              <label><input type="radio" name="burning" value="None" checked> None</label>
              <label><input type="radio" name="burning" value="Moderate"> Moderate</label>
              <label><input type="radio" name="burning" value="Severe"> Severe</label>
            </div>
          </div>

          <div>
            <label class="block text-sm">Do you notice any unusual odor (especially feet/groin)?</label>
            <select name="odor" class="mt-1 block w-full border rounded p-2">
              <option>No</option><option>Yes</option>
            </select>
          </div>

          <div>
            <label class="block text-sm">How long have you had these symptoms?</label>
            <select name="duration" class="mt-1 block w-full border rounded p-2">
              <option>&lt;1 week</option><option selected>1-4 weeks</option><option>&gt;1 month</option>
            </select>
          </div>

          <div>
            <label class="block text-sm">Have these symptoms recurred before?</label>
            <select name="recurrence" class="mt-1 block w-full border rounded p-2">
              <option>First time</option><option>Occasional</option><option>Frequent</option>
            </select>
          </div>

          <div>
            <label class="block text-sm">(Optional) Upload a photo of the affected area</label>
            <input type="file" name="image" accept="image/*" class="mt-2">
          </div>
        </div>
      </div>

      <div class="text-center">
        <button type="submit" class="bg-cyan-600 text-white py-2 px-6 rounded shadow hover:bg-cyan-700">
          Upload Picture & Get Assessment
        </button>
      </div>
    </form>
  </main>

  <footer class="max-w-3xl mx-auto text-center text-xs text-gray-500 mt-6 mb-6">
    XAVIER · 2025 — Probabilistic assessment only. See a dermatologist for diagnosis.
  </footer>
</body>
</html>
