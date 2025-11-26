<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        Category::factory(1000)->create();

         $countries = [
            ['name' => 'Россия'],
            ['name' => 'United Kingdom'],
            ['name' => 'Germany'],
            ['name' => 'France'],
            ['name' => 'Italy'],
            ['name' => 'Spain'],
            ['name' => 'Japan'],
            ['name' => 'Canada'],
            ['name' => 'Australia'],
            ['name' => 'Brazil'],
            ['name' => 'United States'],
            ['name' => 'China'],
            ['name' => 'India'],
            ['name' => 'Mexico'],
            ['name' => 'South Korea'],
            ['name' => 'Netherlands'],
            ['name' => 'Switzerland'],
            ['name' => 'Sweden'],
            ['name' => 'Norway'],
            ['name' => 'Denmark'],
            ['name' => 'Finland'],
            ['name' => 'Poland'],
            ['name' => 'Ukraine'],
            ['name' => 'Belarus'],
            ['name' => 'Czech Republic'],
            ['name' => 'Austria'],
            ['name' => 'Hungary'],
            ['name' => 'Romania'],
            ['name' => 'Bulgaria'],
            ['name' => 'Greece'],
            ['name' => 'Turkey'],
            ['name' => 'Portugal'],
            ['name' => 'Ireland'],
            ['name' => 'Belgium'],
            ['name' => 'Luxembourg'],
            ['name' => 'Monaco'],
            ['name' => 'Andorra'],
            ['name' => 'San Marino'],
            ['name' => 'Vatican City'],
            ['name' => 'Malta'],
            ['name' => 'Cyprus'],
            ['name' => 'Iceland'],
            ['name' => 'Estonia'],
            ['name' => 'Latvia'],
            ['name' => 'Lithuania'],
            ['name' => 'Slovakia'],
            ['name' => 'Slovenia'],
            ['name' => 'Croatia'],
            ['name' => 'Bosnia and Herzegovina'],
            ['name' => 'Serbia'],
            ['name' => 'Montenegro'],
            ['name' => 'Albania'],
            ['name' => 'North Macedonia'],
            ['name' => 'Kosovo'],
            ['name' => 'Moldova'],
            ['name' => 'Georgia'],
            ['name' => 'Armenia'],
            ['name' => 'Azerbaijan'],
            ['name' => 'Kazakhstan'],
            ['name' => 'Uzbekistan'],
            ['name' => 'Turkmenistan'],
            ['name' => 'Kyrgyzstan'],
            ['name' => 'Tajikistan'],
            ['name' => 'Israel'],
            ['name' => 'Jordan'],
            ['name' => 'Lebanon'],
            ['name' => 'Syria'],
            ['name' => 'Iraq'],
            ['name' => 'Iran'],
            ['name' => 'Saudi Arabia'],
            ['name' => 'United Arab Emirates'],
            ['name' => 'Qatar'],
            ['name' => 'Kuwait'],
            ['name' => 'Oman'],
            ['name' => 'Yemen'],
            ['name' => 'Egypt'],
            ['name' => 'Morocco'],
            ['name' => 'Algeria'],
            ['name' => 'Tunisia'],
            ['name' => 'Libya'],
            ['name' => 'Sudan'],
            ['name' => 'South Africa'],
            ['name' => 'Nigeria'],
            ['name' => 'Kenya'],
            ['name' => 'Ethiopia'],
            ['name' => 'Ghana'],
            ['name' => 'Uganda'],
            ['name' => 'Tanzania'],
            ['name' => 'Angola'],
            ['name' => 'Mozambique'],
            ['name' => 'Madagascar'],
            ['name' => 'Zimbabwe'],
            ['name' => 'Zambia'],
            ['name' => 'Senegal'],
            ['name' => 'Argentina'],
            ['name' => 'Chile'],
            ['name' => 'Peru'],
            ['name' => 'Colombia'],
            ['name' => 'Venezuela'],
            ['name' => 'Ecuador'],
            ['name' => 'Bolivia'],
            ['name' => 'Paraguay'],
            ['name' => 'Uruguay'],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}
