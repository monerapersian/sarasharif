<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SaraInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function index()
    {
        $sara = SaraInformation::first();

        return view('pages.contact.index', compact('sara'));
    }

    public function captcha(Request $request)
    {
        $code = (string) random_int(10000, 99999);

        $request->session()->put('contact_captcha', $code);

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="160" height="55" viewBox="0 0 160 55">';
        $svg .= '<rect width="160" height="55" rx="8" fill="#f3f0e9"/>';

        for ($i = 0; $i < 6; $i++) {
            $x1 = random_int(0, 160);
            $y1 = random_int(0, 55);
            $x2 = random_int(0, 160);
            $y2 = random_int(0, 55);

            $svg .= '<line x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '" stroke="#a67c52" stroke-opacity=".35" stroke-width="1.5"/>';
        }

        for ($i = 0; $i < 35; $i++) {
            $x = random_int(0, 160);
            $y = random_int(0, 55);

            $svg .= '<circle cx="' . $x . '" cy="' . $y . '" r="1" fill="#0f4c3a" fill-opacity=".35"/>';
        }

        $svg .= '<text x="80" y="37" text-anchor="middle" font-size="27" font-weight="bold" letter-spacing="7" fill="#0f4c3a" font-family="Arial, sans-serif">' . $code . '</text>';
        $svg .= '</svg>';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'captcha' => [
                'required',
                'string',
                'size:5',
                function ($attribute, $value, $fail) use ($request) {
                    $captchaCode = $request->session()->get('contact_captcha');

                    if (!$captchaCode || !hash_equals($captchaCode, $value)) {
                        $fail('کد امنیتی وارد شده صحیح نیست.');
                    }
                },
            ],
        ], [
            'captcha.required' => 'لطفاً کد امنیتی را وارد کنید.',
            'captcha.size' => 'کد امنیتی باید ۵ رقم باشد.',
        ]);

        $request->session()->forget('contact_captcha');

        unset($validated['captcha']);

        ContactMessage::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'پیام شما با موفقیت ارسال شد. در اولین فرصت با شما تماس خواهیم گرفت.');
    }
}