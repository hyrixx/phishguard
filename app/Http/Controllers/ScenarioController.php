<?php

namespace App\Http\Controllers;

use App\Models\Scenario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
class ScenarioController extends Controller
{
    // Rules the form must follow (used by store and update)
    private function rules()
    {
        return [
            'type' => 'required|in:sms,email,website,call,random',
            'title' => 'required|string|max:150',
            'sender' => 'nullable|string|max:150',
            'url' => 'nullable|string|max:255',
            'content' => 'required|string|max:2000',
            'is_scam' => 'required|boolean',
            'explanation' => 'required|string|max:1500',
        ];
    }

    // List the scenarios, 15 per page
    public function index()
    {
        $scenarios = Scenario::latest()->paginate(15);
        return view('admin.scenarios.index', ['scenarios' => $scenarios]);
    }

    // Empty form
    public function create()
    {
        $new_scenario = new Scenario(['is_scam' => true, 'active' => true]);
        return view('admin.scenarios.form', ['scenario' => $new_scenario]);
    }

    // Save a new scenario
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['active'] = $request->boolean('active');
        Scenario::create($data);
        return redirect()->route('admin.scenarios.index')->with('ok', 'Scenario created.');
    }

    // Form filled with an existing scenario
    public function edit(Scenario $scenario)
    {
        return view('admin.scenarios.form', ['scenario' => $scenario]);
    }

    public function generate(Request $request)
    {
        $request->validate(['type' => 'required|in:sms,email,website,call,random']);

        $selected_type = $request->input('type');

        if ($request->type === 'random') {
            $type = array_rand(Scenario::TYPES);
        } else {
            $type = $selected_type;
        }

        $key = config('services.gemini.key');
        if (!$key) {
            return back()->with('error', 'The AI key is missing. Add it to the .env file.');
        }

        // PHP picks scam or safe randomly
        $isScam = rand(0, 1);

        $banks = [
            'National Bank of Egypt' => 'nbe.com.eg',
            'Banque Misr' => 'banquemisr.com',
            'CIB' => 'cibeg.com',
            'ALEXBANK' => 'alexbank.com',
            'Arab African International Bank' => 'aaib.com'
        ];
        $bank = array_rand($banks);
        $url = $banks[$bank];

        $prefixes = ['010', '011', '012', '015'];
        $phone = $prefixes[array_rand($prefixes)] . rand(10000000, 99999999);

        // stories: [type][1 = scam, 0 = safe]
        $stories = [
            'sms' => [
                1 => [
                    'a stranger says they sent money to your wallet by mistake and begs you to send it back',
                    'a package is waiting and a small delivery fee must be paid through a link',
                    'a prize was won and card details are needed through a link',
                    'a message asking to send the OTP, PIN, or the card details',
                ],
                0 => [
                    'a normal alert that money was received, asking for nothing',
                    'a card purchase alert',
                    'a reminder of a credit card payment date',
                ],
            ],
            'email' => [
                1 => [
                    'the account is locked, verify through a link', 'a fake refund', 'a fake job offer asking for a fee',
                    'an email asking to send the PIN, OTP, or card details'
                ],
                0 => ['a monthly statement is ready', 'a notice about new branch hours', 'a warning about common scams'],
            ],
            'website' => [
                1 => ['a login website page asking for PIN and OTP', 'a gift website page asking for card details'],
                0 => ['a normal online banking login page', 'a page giving safety tips'],
            ],
            'call' => [
                1 => [
                    'a call from a fake bank employee asks for the OTP, PIN, or card details',
                    'a caller says a relative is in trouble and needs money now'
                ],
                0 => [
                    'a call that is an automated reminder that asks for nothing',
                    'a call from a genuine employee says a new card is ready at the branch'
                ],
            ],
        ];
        $list = $stories[$type][$isScam];
        $story = $list[array_rand($list)];

        $kind = 'a genuine, safe';
        $linkRule = "Any link must use the official domain $url exactly, with https.";
        if ($isScam == 1) {
            $kind = 'a scam';
            $linkRule = "Any link must be a lookalike of $url but NOT that domain.";
        }

        // old titles, so the AI does not repeat them
        $oldTitles = Scenario::where('type', $type)->latest()->limit(15)->pluck('title')->implode('; ');

        $prompt = "Write one realistic training example for a scam awareness course in Egypt. "
            . "It is $kind case of type $type. The story: $story. The bank, if one is needed, is $bank. "
            . "Write it like a real message from real life, with a random Egyptian first names if needed, an amount in EGP if needed and natural wording. "
            . "Do not make it obviously fake or obviously safe. "
            . "Only include a link if the story needs one. $linkRule "
            . "For website, put the link in url. For sms and email, put it inside content. "
            . "If a phone number is needed, use $phone. For sms and call, choose a suitable sender. "
            . "The explanation must point to the clues in THIS example, in your own varied wording. "
            . "Do not reuse these titles or their ideas: $oldTitles. "
            . "Answer with JSON only, using these keys: title, sender, url, content, explanation. "
            . "All values are strings. Use an empty string if a key does not apply.";

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . config('services.gemini.model') . ':generateContent';

        // send the request (wait 30 seconds at most)
        try {
            $response = Http::withHeaders(['x-goog-api-key' => $key])
                ->timeout(30)
                ->post($url, [
                    'contents' => [['parts' => [['text' => $prompt]]]],
                    'generationConfig' => ['responseMimeType' => 'application/json'],
                ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Could not reach the AI. Try again.');
        }

        if ($response->failed()) {
            return back()->with('error', 'The AI request failed (error ' . $response->status() . ').');
        }

        // turn the AI's text into a PHP array
        $draft = json_decode($response->json('candidates.0.content.parts.0.text') ?? '', true);
        if (!is_array($draft)) {
            return back()->with('error', 'The AI gave a bad answer. Try again.');
        }

        // we choose these ourselves, not the model
        $draft['type'] = $type;
        $draft['generate_type'] = $selected_type;
        $draft['is_scam'] = $isScam;
        $draft['active'] = 1;

        // check the draft with the same rules as the form
        if (Validator::make($draft, $this->rules())->fails()) {
            return back()->with('error', 'The AI draft was incomplete. Try again.');
        }

        // open the New scenario form with the boxes filled in
        return redirect()->route('admin.scenarios.create')
            ->withInput($draft)
            ->with('ok', 'Draft ready. Read it carefully before you save.');
    }

    // Save the changes
    public function update(Request $request, Scenario $scenario)
    {
        $data = $request->validate($this->rules());
        $data['active'] = $request->boolean('active');
        $scenario->update($data);
        return redirect()->route('admin.scenarios.index')->with('ok', 'Scenario updated.');
    }

    // Delete a scenario
    public function destroy(Scenario $scenario)
    {
        $scenario->delete();
        return redirect()->route('admin.scenarios.index')->with('ok', 'Scenario deleted.');
    }
}
