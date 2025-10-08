<?php

use App\Livewire\Pages\Home;
use App\Livewire\Pages\AnalyzeSkin;
use App\Livewire\Pages\SymptomsQuestionnaire;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/symptoms-questionnaire', SymptomsQuestionnaire::class)->name('symptoms-questionnaire');
Route::get('/analyze-skin', AnalyzeSkin::class)->name('analyze-skin');

