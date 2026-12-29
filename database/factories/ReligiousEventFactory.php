<?php

namespace Database\Factories;

use App\Models\ReligiousEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReligiousEvent>
 */
class ReligiousEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ReligiousEvent::CATEGORIES;
        $locations = [
            'Masjid Kampus Al-Hikmah',
            'Auditorium Utama Gedung A',
            'Online (Zoom & YouTube)',
            'Aula Fakultas Tarbiyah',
            'Ruang Seminar Ma\'had Al-Jami\'ah',
        ];
        $speakers = [
            'Prof. Dr. KH. Ahmad Fauzan, M.Ag.',
            'Ustadz Dr. H. Ridwan Kamil, Lc.',
            'Prof. Dr. Hj. Siti Aminah, M.E.',
            'KH. M. Luthfi Hakim, M.A.',
            'Dr. H. Farhan Mubarok, M.H.I.',
            'Ustadz Ahmad Syauqi, M.Pd.I.',
            'Ustadzah Hj. Nurul Hidayah, M.Ag.',
        ];
        $statuses = [
            ReligiousEvent::STATUS_UPCOMING,
            ReligiousEvent::STATUS_ONGOING,
            ReligiousEvent::STATUS_COMPLETED,
        ];

        $eventDate = fake()->dateTimeBetween('-1 month', '+2 months');

        return [
            'title' => 'Kajian '.fake()->sentence(4),
            'speaker' => fake()->randomElement($speakers),
            'category' => fake()->randomElement($categories),
            'event_date' => $eventDate->format('Y-m-d'),
            'start_time' => fake()->randomElement(['07:30:00', '09:00:00', '10:00:00', '13:00:00', '16:00:00', '19:30:00']),
            'location' => fake()->randomElement($locations),
            'description' => fake()->paragraph(3),
            'status' => fake()->randomElement($statuses),
        ];
    }

    /**
     * State untuk agenda berstatus mendatang.
     */
    public function upcoming(): static
    {
        return $this->state(fn (array $attributes) => [
            'event_date' => fake()->dateTimeBetween('+1 day', '+2 months')->format('Y-m-d'),
            'status' => ReligiousEvent::STATUS_UPCOMING,
        ]);
    }

    /**
     * State untuk agenda berstatus selesai.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'event_date' => fake()->dateTimeBetween('-2 months', '-1 day')->format('Y-m-d'),
            'status' => ReligiousEvent::STATUS_COMPLETED,
        ]);
    }
}
