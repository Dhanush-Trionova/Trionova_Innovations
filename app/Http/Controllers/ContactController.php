<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function submitForm(Request $request)
    {
        $rules = [
            'name' => 'required|min:3',
            'phone' => 'required|digits:10',
            'email' => 'required|email',
            'business' => 'required',
        ];

        // Only require captcha for normal website form (skip on local)
        if (! $request->ajax() && ! app()->environment('local')) {
            $rules['g-recaptcha-response'] = 'required';
        }

        $request->validate($rules, [
            'name.required' => 'Name is required.',
            'name.min' => 'Name must be at least 3 characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'business.required' => 'Business is required.',
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
        ]);

        // ✅ Verify Google reCAPTCHA
        // ✅ Verify Google reCAPTCHA only for website form (skip on local)
        if (! $request->ajax() && ! app()->environment('local')) {

            $captcha = Http::asForm()->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret' => env('RECAPTCHA_SECRET_KEY'),
                    'response' => $request->input('g-recaptcha-response'),
                    'remoteip' => $request->ip(),
                ]
            );

            if (! $captcha->json('success')) {
                return back()->withErrors([
                    'captcha' => 'Captcha verification failed.',
                ])->withInput();
            }

        }

        $referrer = $request->headers->get('referer') ?? 'Direct / Unknown';

        $utm_source = $request->query('utm_source') ?? 'N/A';
        $utm_medium = $request->query('utm_medium') ?? 'N/A';
        $utm_campaign = $request->query('utm_campaign') ?? 'N/A';
        $gclid = $request->gclid ?? 'N/A';

        // ✅ Prepare form data
        $formData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'business' => $request->business,
            'message' => $request->message,
            'referrer' => $referrer,
            'utm_source' => $utm_source,
            'utm_medium' => $utm_medium,
            'utm_campaign' => $utm_campaign,
            'gclid' => $gclid,
        ];

        try {
            $apiKey = config('services.brevo.key') ?: env('BREVO_API_KEY');

            $response = Http::withHeaders([
                'api-key' => $apiKey,
                'Content-Type' => 'application/json',
                'accept' => 'application/json',
            ])->post('https://api.brevo.com/v3/smtp/email', [

                'sender' => [
                    'name' => 'Trionova',
                    'email' => 'info@trionova.in',
                ],

                "to" => [
                    ["email" => "durgadevi@trionova.in"],
                    ["email" => "prakas@trionova.in"],
                    ["email" => "info@trionova.in"]
                ],

                'subject' => 'New Contact Form Submission',

                'htmlContent' => "
                    <h2>New Contact Form Submission</h2>

                    <p><strong>Name:</strong> {$formData['name']}</p>
                    <p><strong>Email:</strong> {$formData['email']}</p>
                    <p><strong>Phone:</strong> {$formData['phone']}</p>
                    <p><strong>Business:</strong> {$formData['business']}</p>
                    <p><strong>Message:</strong> ".($formData['message'] ?? 'N/A')."</p>

                    <hr>

                    <h3>Lead Source</h3>

                    <p><strong>Referrer:</strong> {$formData['referrer']}</p>
                    <p><strong>Source:</strong> {$formData['utm_source']}</p>
                    <p><strong>Medium:</strong> {$formData['utm_medium']}</p>
                    <p><strong>Campaign:</strong> {$formData['utm_campaign']}</p>
                    <p><strong>Google Click ID:</strong> {$formData['gclid']}</p>
                ",
            ]);

            // ✅ Log response for debugging
            Log::info('Brevo Email Response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

        } catch (\Exception $e) {

            Log::error('Brevo Email Error', [
                'error' => $e->getMessage(),
            ]);

        }

        if ($request->ajax()) {

            return response()->json([
                'success' => true,
                'message' => 'Thank you! Our team will contact you soon.',
            ]);

        }

        return redirect('/thank-you');
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            // dns: the address's domain must be able to receive email.
            'email' => 'required|email:rfc,dns|max:254',
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Please enter a valid email address.',
        ]);

        $email = Str::lower(trim($request->email));
        $ip = $request->ip();

        // Bot checks. A blocked request gets the same "thank you" answer as a real one,
        // so bots cannot tell they were stopped, but nothing is emailed.

        // 1. Hidden field: invisible to people, but bots fill in every field.
        if (filled($request->input('nl_website'))) {
            return $this->newsletterBlocked('hidden field filled', $email, $ip, $request);
        }

        // 2. The form carries the (encrypted) time it was shown; real people take more than 3 seconds.
        try {
            $shownAt = (int) Crypt::decryptString((string) $request->input('form_ts'));
        } catch (\Throwable $e) {
            $shownAt = 0;
        }
        if ($shownAt === 0 || now()->timestamp - $shownAt < 3) {
            return $this->newsletterBlocked($shownAt === 0 ? 'missing form timestamp' : 'submitted too fast', $email, $ip, $request);
        }

        // 3. At most 3 sign-ups per IP address per hour.
        $rateKey = 'newsletter:ip:' . $ip;
        if (RateLimiter::tooManyAttempts($rateKey, 3)) {
            return $this->newsletterBlocked('rate limit', $email, $ip, $request);
        }
        RateLimiter::hit($rateKey, 3600);

        // 4. Each address is only ever emailed once.
        $seenKey = 'newsletter:email:' . sha1($email);
        if (! Cache::add($seenKey, now()->toIso8601String(), now()->addYears(5))) {
            return $this->newsletterBlocked('already subscribed', $email, $ip, $request);
        }

        $referrer = $request->headers->get('referer') ?? 'Direct / Unknown';
        $apiKey = config('services.brevo.key') ?: env('BREVO_API_KEY');

        try {
            // 1. Send Welcome / Confirmation Email directly to the subscriber
            $subscriberResponse = Http::withHeaders([
                'api-key' => $apiKey,
                'Content-Type' => 'application/json',
                'accept' => 'application/json',
            ])->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => [
                    'name' => 'Trionova Innovations',
                    'email' => 'info@trionova.in',
                ],
                'to' => [
                    ['email' => $email],
                ],
                'subject' => 'Welcome to Trionova Innovations Newsletter!',
                'htmlContent' => "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; color: #333; line-height: 1.6;'>
                        <div style='text-align: center; padding-bottom: 20px; border-bottom: 2px solid #032379;'>
                            <h1 style='color: #032379; margin: 0;'>Trionova Innovations</h1>
                        </div>
                        <div style='padding: 20px 0;'>
                            <h2 style='color: #032379;'>Thank you for subscribing!</h2>
                            <p>Hello,</p>
                            <p>Thank you for subscribing to the Trionova Innovations newsletter. You will now receive our latest case studies, technology insights, and engineering updates directly in your inbox.</p>
                            <p>If you have any questions or would like to learn more about our enterprise solutions, feel free to reach out to us at <a href='mailto:info@trionova.in' style='color: #032379; font-weight: bold;'>info@trionova.in</a>.</p>
                            <p>Best regards,<br><strong>Trionova Innovations Team</strong></p>
                        </div>
                        <div style='border-top: 1px solid #eee; padding-top: 15px; text-align: center; font-size: 12px; color: #777;'>
                            <p>&copy; " . date('Y') . " Trionova Innovations. All rights reserved.</p>
                        </div>
                    </div>
                ",
            ]);

            // 2. Send Notification Email to Admin Team
            $adminResponse = Http::withHeaders([
                'api-key' => $apiKey,
                'Content-Type' => 'application/json',
                'accept' => 'application/json',
            ])->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => [
                    'name' => 'Trionova Newsletter',
                    'email' => 'info@trionova.in',
                ],
                'to' => [
                    ['email' => 'durgadevi@trionova.in'],
                    ['email' => 'prakas@trionova.in'],
                    ['email' => 'info@trionova.in'],
                ],
                'subject' => 'New Newsletter Subscription: ' . $email,
                'htmlContent' => "
                    <h2>New Newsletter Subscription</h2>
                    <p><strong>Subscriber Email:</strong> {$email}</p>
                    <p><strong>Page Source:</strong> {$referrer}</p>
                    <p><strong>Subscribed At:</strong> " . now()->format('Y-m-d H:i:s') . "</p>
                ",
            ]);

            Log::info('Brevo Newsletter Subscriber Email Response', [
                'status' => $subscriberResponse->status(),
                'body' => $subscriberResponse->body(),
            ]);

            Log::info('Brevo Newsletter Admin Email Response', [
                'status' => $adminResponse->status(),
                'body' => $adminResponse->body(),
            ]);

        } catch (\Exception $e) {
            // Sending failed, so let the same address try again later.
            Cache::forget($seenKey);
            Log::error('Brevo Newsletter Error', [
                'error' => $e->getMessage(),
            ]);
        }

        return $this->newsletterThanks($request);
    }

    private function newsletterThanks(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing! A confirmation email has been sent to your inbox.',
            ]);
        }

        return redirect('/thank-you');
    }

    private function newsletterBlocked(string $reason, string $email, ?string $ip, Request $request)
    {
        Log::notice('Newsletter sign-up blocked', [
            'reason' => $reason,
            'email' => $email,
            'ip' => $ip,
            'page' => $request->headers->get('referer'),
        ]);

        return $this->newsletterThanks($request);
    }
}
