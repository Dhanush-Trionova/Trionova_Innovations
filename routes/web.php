<?php

use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PagesController::class, 'home'])->name('home');

Route::get('/about-us', [PagesController::class, 'about'])->name('about');
Route::get('/contact', [PagesController::class, 'contact']);
Route::get('/thank-you', [PagesController::class, 'thankyou']);

Route::get('/business-solution', [PagesController::class, 'businessSolution']);
Route::get('/flutter-app-development-company-in-chennai', [PagesController::class, 'flutter']);

Route::get('/mobile-app-company-in-chennai', [PagesController::class, 'mobileApp'])->name('mobile-app');

// Retired city landing pages (views removed) - permanently redirect to the main mobile app page
foreach (['dubai', 'uae', 'tamilnadu', 'coimbatore', 'salem', 'erode'] as $city) {
    Route::permanentRedirect("/mobile-app-development-company-in-{$city}", '/mobile-app-company-in-chennai');
}

Route::get('/consulting', [PagesController::class, 'consulting']);
Route::get('/software-development-company-chennai', [PagesController::class, 'software']);
Route::permanentRedirect('/software-development', '/software-development-company-chennai');
Route::get('/Support', [PagesController::class, 'support']);

Route::get('/Engineering', [PagesController::class, 'engineering']);
Route::get('/cloud-service', [PagesController::class, 'cloudService']);
Route::get('/AI', [PagesController::class, 'ai']);
Route::get('/products', [PagesController::class, 'products']);
Route::get('/Data-Science', [PagesController::class, 'dataScience'])->name('data-science');

Route::get('/DigitalPrograming', [PagesController::class, 'digitalProgramming']);
Route::get('/ui-ux-design', [PagesController::class, 'uiux']);
Route::get('/seo-sem-company-in-chennai', [PagesController::class, 'seoSem']);
Route::get('/google-services', [PagesController::class, 'googleServices']);
Route::get('/web-development-company-chennai', [PagesController::class, 'webDevelopment']);
Route::permanentRedirect('/Web-Development', '/web-development-company-chennai');

// Lowercase variants of mixed-case URLs (routes are case-sensitive, so these used to 404)
Route::permanentRedirect('/web-development', '/web-development-company-chennai');
Route::permanentRedirect('/support', '/Support');
Route::permanentRedirect('/engineering', '/Engineering');
Route::permanentRedirect('/ai', '/AI');
Route::permanentRedirect('/data-science', '/Data-Science');

Route::get('/Fullstack-Developer-Training-Placement', [PagesController::class, 'fullStack'])->name('full-stock');
Route::get('/digital-marketing', [PagesController::class, 'digitalMarketing']);
Route::get('/AI-course', [PagesController::class, 'aiCourse']);
Route::get('/salesforce-admin', [PagesController::class, 'salesforceAdmin']);
Route::get('/salesforce-ba', [PagesController::class, 'salesforceBa']);
Route::get('/power-BI', [PagesController::class, 'powerBI']);
Route::get('/tech-school-data-science', [PagesController::class, 'techSchool']);

Route::get('/privacypolicy', [PagesController::class, 'privacyPolicy']);
Route::get('/termsandconditions', [PagesController::class, 'termsConditions']);
Route::get('/tech-AI', [PagesController::class, 'techAI']);
Route::get('/services', [PagesController::class, 'services']);

Route::get('/zoho-books', [PagesController::class, 'zohoBooks']);

Route::get('/scriberry', [PagesController::class, 'scriberry'])->name('scriberry');
Route::get('/flutter-app-development-company-in-canada', [PagesController::class, 'fluttercanada'])->name('fluttercanada');

Route::post('/send-greeting', [PageController::class, 'sendGreeting'])->name('send.greeting');
Route::get('/copy-rights', [PagesController::class, 'copyrights'])->name('copyrights');

Route::get('/mobile-app-development-company-in-chennai', [PagesController::class, 'mobileAppChennai'])->name('mobile-app');
Route::get('/just-build-it', [PagesController::class, 'justBuildIt'])->name('just-build-it');

Route::get('/case-studies', [PagesController::class, 'casestudy'])->name('case-study');

// Case Study //
Route::view('/case-studies/ride-yellow', 'case-study.ride-yellow');
Route::view('/case-studies/dots-fashion', 'case-study.dots');
Route::view('/case-studies/global-travel', 'case-study.travel');
Route::view('/case-studies/scribe-ai', 'case-study.scribe-ai');
Route::view('/case-studies/ganesh-electricals', 'case-study.ganesh-electrical');
Route::view('/case-studies/spectrum-life-school', 'case-study.spectrum');
// CapsoVision case study removed: send old links and search results to the case studies list.
Route::permanentRedirect('/case-studies/capsovision', '/case-studies');
Route::view('/case-studies/nova-cosmetics', 'case-study.nova-cosmetics');
Route::view('/case-studies/cliff-academy', 'case-study.cliff-school');
Route::view('/case-studies/madhura-polymers', 'case-study.madhura-polymers');
Route::view('/case-studies/mangalyacheppu', 'case-study.mangalyacheppu');

Route::post('/contact-submit', [ContactController::class, 'submitForm'])
    ->name('contact.submit');

Route::post('/subscribe-newsletter', [ContactController::class, 'subscribe'])
    ->name('newsletter.subscribe');

Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])
    ->name('chatbot.chat')
    ->middleware('throttle:30,1');

    Route::post('/voice-to-text', [ChatbotController::class, 'voiceToText'])
    ->name('voice.to.text');

