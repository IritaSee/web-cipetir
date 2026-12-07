<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_pages_load_successfully(): void
    {
        $routes = ['/', '/profil', '/struktur', '/layanan', '/potensi', '/apbdes', '/statistik', '/galeri', '/pengaduan'];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_citizen_can_submit_complaint_and_track_ticket(): void
    {
        $response = $this->postJson(route('complaints.store'), [
            'sender_name' => 'Asep Saepuloh',
            'sender_phone' => '081234567899',
            'category' => 'Infrastruktur & Jalan',
            'subject' => 'Lampu PJU Mati di Kp. Babakan',
            'message' => 'Lampu jalan mati sejak 3 hari lalu.',
        ]);

        $response->assertCreated();
        $ticketCode = $response->json('ticket.ticket_code');
        $this->assertMatchesRegularExpression('/^CPT-\d{4}-\d{3}$/', $ticketCode);

        $this->assertDatabaseHas('complaints', [
            'ticket_code' => $ticketCode,
            'sender_name' => 'Asep Saepuloh',
            'status' => 'Menunggu Verifikasi',
        ]);

        $trackResponse = $this->getJson(route('complaints.track', ['ticket_code' => $ticketCode]));
        $trackResponse->assertOk()->assertJson([
            'found' => true,
            'ticket' => [
                'ticket_code' => $ticketCode,
                'subject' => 'Lampu PJU Mati di Kp. Babakan',
            ],
        ]);
    }
}
