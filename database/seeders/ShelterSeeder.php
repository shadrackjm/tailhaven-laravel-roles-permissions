<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ShelterSeeder extends Seeder
{
    public function run(): void
    {
        $leo = User::where('email', 'leo@example.com')->first();
        $emma = User::where('email', 'emma@example.com')->first();
        $sam = User::where('email', 'sam@example.com')->first();

        $animals = [
            ['Biscuit', 'dog', 'Beagle mix', 'male', 26, 'available', 'Loves long walks and anyone holding a snack.'],
            ['Luna', 'cat', 'Domestic shorthair', 'female', 14, 'available', 'Quiet, curious, and the queen of every sunny window.'],
            ['Max', 'dog', 'German Shepherd', 'male', 60, 'on-hold', 'A gentle giant who already knows sit, stay and paw.'],
            ['Pepper', 'cat', 'Tabby', 'female', 4, 'intake', 'Found under a porch with her brother Salt.'],
            ['Salt', 'cat', 'Tabby', 'male', 4, 'intake', 'Pepper\'s brother. Purrs the moment you say his name.'],
            ['Willow', 'dog', 'Greyhound', 'female', 48, 'fostered', 'A retired racer learning to love the sofa.'],
            ['Ziggy', 'rabbit', 'Holland Lop', 'male', 18, 'available', 'Binkies every morning when the hay arrives.'],
            ['Daisy', 'dog', 'Labrador', 'female', 8, 'available', 'All paws and tail. Needs a family with energy.'],
            ['Oscar', 'cat', 'Maine Coon', 'male', 72, 'available', 'A big, calm lap cat looking for a quiet home.'],
            ['Rosie', 'dog', 'Pit Bull mix', 'female', 36, 'adopted', 'Went home with the Carter family last month.'],
            ['Clover', 'rabbit', 'Lionhead', 'female', 10, 'available', 'Fluffy, shy at first, then follows you everywhere.'],
            ['Bear', 'dog', 'Chow Chow mix', 'male', 84, 'on-hold', 'A senior gentleman who snores like a tractor.'],
        ];

        foreach ($animals as $i => [$name, $species, $breed, $sex, $age, $status, $story]) {
            $animal = Animal::create([
                'name' => $name, 'species' => $species, 'breed' => $breed, 'sex' => $sex,
                'age_months' => $age, 'status' => $status, 'story' => $story,
                'intake_date' => now()->subDays(5 + $i * 6),
            ]);

            $animal->medicalNotes()->create([
                'user_id' => $leo->id, 'type' => 'check-up',
                'notes' => 'Intake exam. Healthy weight, teeth fine, microchip added.',
                'noted_on' => $animal->intake_date,
            ]);

            $animal->careLogs()->create([
                'user_id' => $i % 2 ? $emma->id : $sam->id,
                'activity' => $species === 'dog' ? 'walk' : 'play',
                'note' => $species === 'dog' ? '30 minutes around the park.' : '15 minutes with the feather toy.',
                'logged_at' => now()->subHours($i + 1),
            ]);
        }

        Animal::firstWhere('name', 'Max')->medicalNotes()->create([
            'user_id' => $leo->id, 'type' => 'vaccination',
            'notes' => 'Rabies booster given. Next one due in a year.', 'noted_on' => now()->subDays(3),
        ]);

        $applications = [
            ['Rosie', 'Grace Carter', 'grace.carter@example.com', 'house with a yard', false, 'approved', 'Ready for a loyal friend.'],
            ['Max', 'Olivia Turner', 'olivia.turner@example.com', 'house with a yard', true, 'reviewing', 'We lost our old shepherd last year and miss having a big dog at home.'],
            ['Bear', 'James Whitfield', 'james.w@example.com', 'house with a yard', false, 'new', 'I am retired and home all day. Bear sounds like my kind of dog.'],
            ['Luna', 'Sophie Martin', 'sophie.martin@example.com', 'apartment', false, 'new', 'Indoor-only flat with lots of windows for Luna to watch the birds.'],
            ['Biscuit', 'Daniel Kim', 'daniel.kim@example.com', 'townhouse', true, 'new', 'Our kids and our friendly older beagle would love a buddy.'],
        ];

        foreach ($applications as [$animal, $name, $email, $home, $pets, $status, $message]) {
            Animal::firstWhere('name', $animal)->applications()->create([
                'applicant_name' => $name, 'email' => $email, 'home_type' => $home,
                'has_other_pets' => $pets, 'status' => $status, 'message' => $message,
            ]);
        }

        $donations = [
            ['Harper Lewis', 250, 'card', 2], ['Northside Bakery', 500, 'bank transfer', 6],
            ['Anonymous', 40, 'cash', 9], ['Ethan Brooks', 75, 'card', 13],
            ['Mia Thompson', 120, 'card', 20], ['Riverside Rotary Club', 1000, 'bank transfer', 27],
        ];

        foreach ($donations as [$donor, $amount, $method, $daysAgo]) {
            Donation::create([
                'donor_name' => $donor, 'amount' => $amount, 'method' => $method,
                'email' => $donor === 'Anonymous' ? null : str($donor)->slug('.').'@example.com',
                'received_on' => now()->subDays($daysAgo),
            ]);
        }
    }
}
