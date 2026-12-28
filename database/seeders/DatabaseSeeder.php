<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Scenario;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@phishguard.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin'
            ]
        );

//        User::updateOrCreate(['email' => 'demo@phishguard.test'],
//            [
//                'name' => 'Demo Student',
//                'password' => Hash::make('password123'),
//                'role' => 'user',
//                'points' => 120
//            ]
//        );

        // [type, title, sender, url, content, is_scam, explanation]
        $scenarios = [
            ['sms', 'Account suspension SMS', 'NBE-Alert', null,
             'Dear customer, your account will be SUSPENDED within 24 hours. Verify your PIN now: bit.ly/nbe-verify', 1,
             'Banks never ask for your PIN by SMS. The message creates panic (24 hours) and uses a shortened link that hides the real destination.'],
            ['sms', 'Card purchase alert', 'CIB', null,
             'Card ending 4821 was used for EGP 350.00 at CARREFOUR. If this was not you, call the number on the back of your card.', 0,
             'This is a normal transaction alert. It has no link and asks for no personal data. It only tells you to use the official number on your card.'],
            ['website', 'Bank sign-in', null, 'https://nbe-egypt-login.com/signin',
             'National Bank of Egypt. Enter your card number, PIN and OTP to continue.', 1,
             'The domain is not the bank\'s real domain, and no real bank login asks for your PIN and OTP together. Always type the bank address yourself.'],
            ['website', 'Internet banking', null, 'https://www.nbe.com.eg/',
             'Internet banking login. Enter your username and password. We will never ask for your PIN or OTP on this page.', 0,
             'The domain is the official one, the connection uses https, and the page only asks for normal login details.'],
            ['call', 'Bank security department call', 'Unknown number', null,
             'Hello, I am from the bank\'s security department. We sent you a code by SMS. Please read it to me so I can cancel a suspicious transfer.', 1,
             'The OTP protects YOU. No bank employee needs it. Scammers trigger a real OTP and ask you to read it so they can approve their own transaction.'],
            ['call', 'Automated statement reminder', 'Your bank (automated)', null,
             'This is an automated reminder: your monthly credit card statement is now available in the mobile app. We never ask for your PIN or OTP by phone.', 0,
             'It asks for nothing and points you to the official app. It is an information-only reminder.'],
            ['email', 'Urgent: account locked', 'support@banquemisr-secure.net', null,
             "Your account has been locked.\nOpen the attached form, fill in your card number, PIN and CVV, and send it back within 12 hours.", 1,
             'The sender domain imitates a bank, there is an attachment asking for sensitive data, and a short deadline pushes you to act without thinking.'],
            ['email', 'Monthly e-statement', 'statements@yourbank.com.eg', null,
             "Your January e-statement is ready.\nLog in to the official mobile app to view it. We will never ask for your password or PIN by email.", 0,
             'No link, no attachment and no request for secrets. It simply directs you to the official app.'],
            ['sms', 'You won 5,000 EGP', 'VF-Cash', null,
             'Congratulations! You won 5,000 EGP. Send a 50 EGP fee to 0100 000 0000 to claim your prize.', 1,
             'Real prizes never require you to pay a fee first. This is an advance-fee scam.'],
            ['sms', 'Money sent by mistake', '+20 100 123 4567', null,
             'Hi, I sent you 2,000 EGP by mistake. Please send it back to this number urgently, thanks!', 1,
             'Check your own balance first. Scammers use fake "mistake" messages to make you send real money. Ask your bank to handle genuine reversals.'],
            ['website', 'Cashback offer page', null, 'http://instapay-rewards.xyz',
             'Get 200 EGP cashback today! Enter your wallet number and PIN to receive it.', 1,
             'The page uses http (no secure padlock), a strange .xyz domain, and asks for your PIN to give you money, which is backwards.'],
            ['website', 'Central Bank of Egypt', null, 'https://www.cbe.org.eg/',
             'Central Bank of Egypt. Public information, publications and statistics. No login is required.', 0,
             'It is an official government domain with https, and it asks you for no personal or financial secrets.'],
            ['call', 'Delivery company call', 'Unknown number', null,
             'Your package is stuck at customs. To release it, give me your card number and CVV to pay a 30 EGP fee.', 1,
             'Delivery fees never need your CVV over the phone. Never give card details to someone who called you.'],
            ['email', 'Work-from-home job offer', 'hr@jobs-egypt-offers.com', null,
             "Earn 10,000 EGP per week from home!\nTo activate your account, first send a 300 EGP registration fee by mobile wallet.", 1,
             'Legitimate employers do not charge you to start work. Easy high pay plus an upfront fee is a classic job scam.'],
            ['sms', 'Your one-time password', 'Vodafone', null,
             'Your OTP is 482915. Do not share it with anyone, even Vodafone staff.', 0,
             'This is safe ONLY if you just requested a code yourself. It warns you not to share it. If you did not request it, ignore it and secure your account.'],
            ['sms', 'Package redelivery link', '+20 111 765 4321', null,
             'Your package could not be delivered. Reschedule here: egypt-post-track.top/x9', 1,
             'It is a surprise message with an unofficial link. Postal services do not send unknown .top links. Track parcels from the official app or site.'],
        ];
        foreach ($scenarios as $scenario) {
            Scenario::updateOrCreate(['title' => $scenario[1], 'type' => $scenario[0]],
                [
                    'sender' => $scenario[2],
                    'url' => $scenario[3],
                    'content' => $scenario[4],
                    'is_scam' => (bool) $scenario[5],
                    'explanation' => $scenario[6],
                    'active' => true,
                ]
            );
        }

        $lessons = [
            ['Never share your PIN or OTP', "Your PIN, CVV and one-time passwords (OTP) are for you only.\nNo bank employee, delivery agent or 'support' person will ever need them.\nIf someone asks, it is a scam, even if they know your name or account number."],
            ['Check the link before you trust it', "Look at the full address, not just the logo.\nWatch for strange endings (.xyz, .top), extra words (nbe-login) and shortened links (bit.ly).\nA padlock (https) alone does not prove a site is real, but no padlock is a red flag.\nType your bank's address yourself or use the official app."],
            ['Beware of urgency and free money', "Scammers want you to act before you think: 'within 24 hours', 'account suspended', 'you won a prize'.\nStop, breathe and verify through an official channel.\nReal prizes never ask you to pay a fee first."],
            ['What to do if you were scammed', "Call your bank right away using the number on your card or official app.\nAsk them to block your card or wallet and change your PIN and passwords.\nKeep screenshots of the messages and report the number or website.\nDo not be embarrassed. Fast action limits the damage."],
        ];
        foreach ($lessons as $lesson) {
            Lesson::updateOrCreate(['title' => $lesson[0]],
                [
                    'body' => $lesson[1]
                ]
            );
        }
    }
}
