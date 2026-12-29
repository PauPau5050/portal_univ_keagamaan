<?php

namespace Tests\Feature;

use App\Models\ReligiousEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalAndAgendaTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Administrator UIN Nusantara',
            'email' => 'admin@uin-nusantara.ac.id',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_public_homepage_loads_with_dynamic_events(): void
    {
        $event = ReligiousEvent::factory()->upcoming()->create([
            'title' => 'Kajian Akhlak Kampus Nusantara',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Universitas Islam Nusantara');
        $response->assertSee($event->title);
        $response->assertSee('campus-asset-01.jpg');
    }

    public function test_public_agenda_page_supports_search_and_filters(): void
    {
        $match = ReligiousEvent::factory()->create([
            'title' => 'Seminar Ekonomi Syariah Nasional',
            'speaker' => 'Prof. Dr. Hj. Siti Aminah',
            'category' => 'Seminar',
            'location' => 'Auditorium Utama Gedung A',
            'status' => ReligiousEvent::STATUS_UPCOMING,
        ]);

        $other = ReligiousEvent::factory()->create([
            'title' => 'Kajian Kitab Kuning Klasik',
            'speaker' => 'Ustadz Ahmad Syauqi',
            'category' => 'Kajian Rutin',
            'location' => 'Masjid Kampus Al-Hikmah',
            'status' => ReligiousEvent::STATUS_COMPLETED,
        ]);

        $this->get(route('agenda.index'))
            ->assertOk()
            ->assertSee($match->title)
            ->assertSee($other->title);

        $this->get(route('agenda.index', ['q' => 'Ekonomi Syariah']))
            ->assertOk()
            ->assertSee($match->title)
            ->assertDontSee($other->title);

        $this->get(route('agenda.index', ['category' => 'Kajian Rutin']))
            ->assertOk()
            ->assertSee($other->title)
            ->assertDontSee($match->title);

        $this->get(route('agenda.index', ['status' => ReligiousEvent::STATUS_UPCOMING]))
            ->assertOk()
            ->assertSee($match->title)
            ->assertDontSee($other->title);
    }

    public function test_public_agenda_detail_page_displays_event_and_related(): void
    {
        $event = ReligiousEvent::factory()->upcoming()->create([
            'title' => 'Tafsir Tematik Etika Keilmuan',
            'category' => 'Kajian Rutin',
            'description' => 'Pembahasan mendalam mengenai etika penuntut ilmu menurut Al-Quran.',
        ]);

        $related = ReligiousEvent::factory()->upcoming()->create([
            'title' => 'Kajian Rutin Fiqih Ibadah',
            'category' => 'Kajian Rutin',
        ]);

        $response = $this->get(route('agenda.show', $event));

        $response->assertOk();
        $response->assertSee($event->title);
        $response->assertSee($event->speaker);
        $response->assertSee($event->description);
        $response->assertSee($related->title);
    }

    public function test_guest_is_redirected_to_login_from_admin_routes(): void
    {
        $event = ReligiousEvent::factory()->create();

        $this->get('/admin')->assertRedirect(route('login'));
        $this->get(route('admin.events.index'))->assertRedirect(route('login'));
        $this->get(route('admin.events.create'))->assertRedirect(route('login'));
        $this->get(route('admin.events.edit', $event))->assertRedirect(route('login'));
        $this->post(route('admin.events.store'), [])->assertRedirect(route('login'));
        $this->put(route('admin.events.update', $event), [])->assertRedirect(route('login'));
        $this->delete(route('admin.events.destroy', $event))->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $admin = $this->createAdmin();

        $this->get(route('login'))->assertOk()->assertSee('Login Panel Admin');

        $this->from(route('login'))
            ->post(route('login.attempt'), [
                'email' => $admin->email,
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.events.index'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_can_perform_full_crud_on_religious_events(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        // Read (dashboard & create form)
        $this->get(route('admin.events.index'))
            ->assertOk()
            ->assertSee('Kelola Agenda Kajian');

        $this->get(route('admin.events.create'))
            ->assertOk()
            ->assertSee('Tambah Agenda Kajian');

        // Create
        $createPayload = [
            'title' => 'Tabligh Akbar Ramadhan 1448 H',
            'speaker' => 'Prof. Dr. KH. Ahmad Fauzan, M.Ag.',
            'category' => 'Tabligh Akbar',
            'event_date' => '2027-02-15',
            'start_time' => '19:30',
            'location' => 'Masjid Kampus Al-Hikmah',
            'description' => 'Tabligh akbar menyambut datangnya bulan suci Ramadhan bersama sivitas akademika.',
            'status' => ReligiousEvent::STATUS_UPCOMING,
        ];

        $this->post(route('admin.events.store'), $createPayload)
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success');

        $event = ReligiousEvent::where('title', $createPayload['title'])->firstOrFail();

        $this->assertDatabaseHas('religious_events', [
            'id' => $event->id,
            'speaker' => $createPayload['speaker'],
            'status' => ReligiousEvent::STATUS_UPCOMING,
        ]);

        // Update (edit form + PUT)
        $this->get(route('admin.events.edit', $event))
            ->assertOk()
            ->assertSee($event->title);

        $updatePayload = [
            'title' => 'Tabligh Akbar Ramadhan 1448 H (Edisi Khusus)',
            'speaker' => 'KH. M. Luthfi Hakim, M.A.',
            'category' => 'Peringatan Hari Besar',
            'event_date' => '2027-02-16',
            'start_time' => '20:00',
            'location' => 'Auditorium Utama Gedung A',
            'description' => 'Pembaruan lokasi dan waktu pelaksanaan tabligh akbar menyambut Ramadhan 1448 H.',
            'status' => ReligiousEvent::STATUS_ONGOING,
        ];

        $this->put(route('admin.events.update', $event), $updatePayload)
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('religious_events', [
            'id' => $event->id,
            'title' => $updatePayload['title'],
            'status' => ReligiousEvent::STATUS_ONGOING,
        ]);

        // Delete
        $this->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('religious_events', [
            'id' => $event->id,
        ]);
    }

    public function test_validation_rejects_empty_required_fields(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $this->from(route('admin.events.create'))
            ->post(route('admin.events.store'), [])
            ->assertRedirect(route('admin.events.create'))
            ->assertSessionHasErrors([
                'title',
                'speaker',
                'category',
                'event_date',
                'start_time',
                'location',
                'description',
                'status',
            ]);

        $this->assertDatabaseCount('religious_events', 0);

        $event = ReligiousEvent::factory()->create();

        $this->from(route('admin.events.edit', $event))
            ->put(route('admin.events.update', $event), [
                'title' => '',
                'status' => 'tidak-valid',
            ])
            ->assertRedirect(route('admin.events.edit', $event))
            ->assertSessionHasErrors([
                'title',
                'speaker',
                'category',
                'event_date',
                'start_time',
                'location',
                'description',
                'status',
            ]);
    }
}
