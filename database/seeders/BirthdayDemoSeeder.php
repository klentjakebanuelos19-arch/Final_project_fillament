<?php

namespace Database\Seeders;

use App\Models\BirthdayGroup;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BirthdayDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            foreach ([
                'Family' => 'Relatives and family celebrations',
                'Friends' => 'Close friends and weekend companions',
                'Coworkers' => 'Teammates and work friends',
            ] as $name => $description) {
                $groups[$name] = BirthdayGroup::firstOrCreate(['name' => $name], ['description' => $description]);
            }

            foreach ([
                ['Family', 'Lina Reyes', '1978-12-19', 'Happy birthday, Tita Lina! See you at dinner tonight.', true],
                ['Friends', 'Paolo Santos', '2002-12-19', 'Happy birthday, Paolo! Coffee is on me today.', false],
                ['Coworkers', 'Bea Lim', '1997-12-20', 'Happy birthday, Bea! Thanks for always helping the team.', false],
                ['Family', 'Nico Reyes', '2004-12-22', 'Happy birthday, Nico! Save me a slice of cake.', false],
                ['Friends', 'Ella Cruz', '2001-12-26', 'Happy birthday, Ella! Here is to more road trips together.', false],
                ['Coworkers', 'Luis Tan', '1993-12-15', 'Happy birthday, Luis! Enjoy your well-earned break.', true],
                ['Friends', 'Iris Garcia', '2000-01-03', 'Happy birthday, Iris! What a great start to the year.', false],
                ['Family', 'Mila Reyes', '1968-02-29', null, false],
                ['Coworkers', 'Carlo Ramos', '1995-04-11', null, false],
                ['Friends', 'Jana Flores', '2003-06-08', null, false],
                ['Family', 'Marco Reyes', '1985-08-23', null, false],
                ['Coworkers', 'Rina Lopez', '1998-11-12', 'Happy birthday, Rina! We loved celebrating with you.', true],
            ] as [$group, $name, $date, $message, $sent]) {
                $birthday = $groups[$group]->birthdays()->firstOrCreate(['name' => $name, 'birth_date' => $date]);

                if ($message !== null) {
                    $birthday->greetings()->firstOrCreate(['message' => $message], ['sent' => $sent]);
                }
            }

            foreach (['ana' => 'Ana Rivera', 'miguel' => 'Miguel Torres', 'sofia' => 'Sofia Mendoza'] as $alias => $name) {
                User::firstOrCreate(['email' => "{$alias}@example.test"], [
                    'name' => $name,
                    'password' => Str::random(48),
                ]);
            }
        });
    }
}
