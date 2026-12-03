<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Befana'],
            [
                'title' => 'Befana',
                'happened_on' => '6 January',
                'place' => 'Italy',
                'summary' => 'An old woman brings sweets to children on Epiphany.',
                'practice' => 'This is Italian. It is not Santa Claus with a new name.',
                'source' => 'Italian custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Día de Reyes'],
            [
                'title' => 'Día de Reyes',
                'happened_on' => '6 January',
                'place' => 'Spain and parts of Latin America',
                'summary' => 'The Three Kings bring the gifts. A rosca cake is shared.',
                'practice' => 'In Spain the parade is on the 5th in many cities.',
                'source' => 'Spanish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Twelve grapes'],
            [
                'title' => 'Twelve grapes',
                'happened_on' => 'Midnight, 31 December',
                'place' => 'Spain',
                'summary' => 'One grape on each bell. A missed grape is a joke, not a sin.',
                'practice' => 'Have the grapes peeled if children are eating.',
                'source' => 'Spanish New Year',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'What not to call a costume'],
            [
                'title' => 'What not to call a costume',
                'happened_on' => 'A festival',
                'place' => 'Europe',
                'summary' => 'A kilt is Scottish. A bunad is Norwegian and regional. A dirndl is Bavarian and Austrian festival dress.',
                'practice' => 'Wear the one you were invited to wear.',
                'source' => 'Dress custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Fado, sean-nós, and a choir'],
            [
                'title' => 'Fado, sean-nós, and a choir',
                'happened_on' => 'Three rooms',
                'place' => 'Lisbon, Ireland, and a parish',
                'summary' => 'Fado is a Portuguese song with a guitarra. Sean-nós is unaccompanied Irish singing. A Lutheran hymn is neither.',
                'practice' => 'One card, one tradition.',
                'source' => 'Song traditions',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A toast'],
            [
                'title' => 'A toast',
                'happened_on' => 'Skål, santé, cin cin',
                'place' => 'Do not mix the table',
                'summary' => 'The word and the eye contact change with the country.',
                'practice' => 'Wait for the host.',
                'source' => 'Table custom',
            ]
        );
    }
}
