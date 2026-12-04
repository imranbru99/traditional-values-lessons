<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Food you do not push'],
            [
                'title' => 'Food you do not push',
                'happened_on' => 'A shared table',
                'place' => 'Anywhere',
                'summary' => 'Pork, beef, alcohol, onion, and fasting days remove foods for reasons you may not see.',
                'practice' => 'Label the dish. Do not insist.',
                'source' => 'Table custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Photographs of prayer'],
            [
                'title' => 'Photographs of prayer',
                'happened_on' => 'A guest\'s camera',
                'place' => 'Anywhere',
                'summary' => 'A bowed head is not content.',
                'practice' => 'Put the camera down unless someone asked you to record.',
                'source' => 'Visitor ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The same moon, three new years'],
            [
                'title' => 'The same moon, three new years',
                'happened_on' => '17 February 2026',
                'place' => 'China, Korea, Vietnam',
                'summary' => 'Spring Festival, Seollal, and Tết can fall on the same moon and still be different meals, clothes, and greetings.',
                'practice' => 'Write three cards or write none.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice; Seoul Metropolitan Government, holidays and events for 2026',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Nowruz beside Lent'],
            [
                'title' => 'Nowruz beside Lent',
                'happened_on' => 'March 2026',
                'place' => 'Iran and Catholic Europe',
                'summary' => '21 March is Nowruz. Carnival and Lent are on another calendar. A global planner shows both and does not merge them.',
                'practice' => 'Two columns, two sources.',
                'source' => 'National and church calendars',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hello is local'],
            [
                'title' => 'Hello is local',
                'happened_on' => 'One word, one language',
                'place' => 'A language exchange',
                'summary' => 'Ni hao, kia ora, salam, and hola do not make a person multilingual.',
                'practice' => 'Learn the reply as well as the greeting.',
                'source' => 'Everyday speech',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A story travels and changes'],
            [
                'title' => 'A story travels and changes',
                'happened_on' => 'For children',
                'place' => 'More than one coast',
                'summary' => 'Anansi in Ghana and Anansi in Jamaica. Cinderella-type tales in Europe and Asia. Say where this telling is from.',
                'practice' => 'Do not claim the oldest version.',
                'source' => 'Folktale scholarship, in brief',
            ]
        );
    }
}
