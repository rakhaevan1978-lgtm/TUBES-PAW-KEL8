<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssignmentAndTaskTest extends TestCase
{
    use RefreshDatabase;

    private function createOrder(array $overrides = []): Order
    {
        $client = Client::create([
            'nama' => 'Klien ' . uniqid(),
            'email' => uniqid('client_') . '@example.com',
            'nomor_whatsapp' => '0812' . random_int(10000000, 99999999),
        ]);

        $service = Service::create([
            'nama_layanan' => 'Layanan ' . uniqid(),
            'harga_standar' => 250000,
            'status' => 'aktif',
        ]);

        return Order::create(array_merge([
            'kode_order' => 'ORD-' . random_int(100000, 999999),
            'klien_id' => $client->id,
            'layanan_id' => $service->id,
            'judul' => 'Desain Logo Esports',
            'subjudul' => 'Tim Turnamen',
            'warna_tema' => 'Biru Neon',
            'referensi' => 'https://example.com/ref',
            'deadline' => now()->addDays(5)->toDateString(),
            'catatan' => 'Gaya futuristik dan tegas.',
            'harga_standar' => 250000,
            'status' => Order::STATUS_ANTRIAN,
        ], $overrides));
    }

    private function makeUser(string $role, bool $active = true): User
    {
        return User::create([
            'name' => ucfirst($role) . ' ' . uniqid(),
            'email' => uniqid($role . '_') . '@example.com',
            'password' => 'password123',
            'role' => $role,
            'is_active' => $active,
        ]);
    }

    public function test_owner_can_assign_and_reassign_designer(): void
    {
        $owner = $this->makeUser(User::ROLE_OWNER);
        $desainerA = $this->makeUser(User::ROLE_DESAINER);
        $desainerB = $this->makeUser(User::ROLE_DESAINER);
        $order = $this->createOrder(['status' => Order::STATUS_ANTRIAN]);

        // Penugasan awal: otomatis ubah status antrian -> dikerjakan & tahap -> sketsa
        $this->actingAs($owner)
            ->patch(route('assignments.assign', $order), ['desainer_id' => $desainerA->id])
            ->assertRedirect()
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame($desainerA->id, $order->desainer_id);
        $this->assertSame(Order::STATUS_DIKERJAKAN, $order->status);
        $this->assertSame(Order::TAHAP_SKETSA, $order->tahap);

        // Pengalihan ke desainer lain bila berhalangan
        $this->actingAs($owner)
            ->patch(route('assignments.assign', $order), ['desainer_id' => $desainerB->id])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame($desainerB->id, $order->fresh()->desainer_id);
    }

    public function test_owner_cannot_assign_unpaid_or_inactive_designer(): void
    {
        $owner = $this->makeUser(User::ROLE_OWNER);
        $activeDesigner = $this->makeUser(User::ROLE_DESAINER, true);
        $inactiveDesigner = $this->makeUser(User::ROLE_DESAINER, false);

        $unpaidOrder = $this->createOrder(['status' => Order::STATUS_MENUNGGU_PEMBAYARAN]);
        $this->actingAs($owner)
            ->patch(route('assignments.assign', $unpaidOrder), ['desainer_id' => $activeDesigner->id])
            ->assertSessionHas('error');
        $this->assertNull($unpaidOrder->fresh()->desainer_id);

        $queuedOrder = $this->createOrder(['status' => Order::STATUS_ANTRIAN]);
        $this->actingAs($owner)
            ->patch(route('assignments.assign', $queuedOrder), ['desainer_id' => $inactiveDesigner->id])
            ->assertSessionHasErrors('desainer_id');
        $this->assertNull($queuedOrder->fresh()->desainer_id);
    }

    public function test_status_and_tahap_transition_rules_are_enforced(): void
    {
        $owner = $this->makeUser(User::ROLE_OWNER);
        $desainer = $this->makeUser(User::ROLE_DESAINER);
        $order = $this->createOrder([
            'desainer_id' => $desainer->id,
            'status' => Order::STATUS_DIKERJAKAN,
            'tahap' => Order::TAHAP_SKETSA,
        ]);

        // Tidak boleh lompat sketsa -> final_file
        $this->actingAs($desainer)
            ->patch(route('desainer.tasks.progress', $order), [
                'status' => Order::STATUS_DIKERJAKAN,
                'tahap' => Order::TAHAP_FINAL_FILE,
            ])
            ->assertSessionHas('error');
        $this->assertSame(Order::TAHAP_SKETSA, $order->fresh()->tahap);

        // Tidak boleh selesai jika tahap belum final_file
        $this->actingAs($desainer)
            ->patch(route('desainer.tasks.progress', $order), [
                'status' => Order::STATUS_SELESAI,
                'tahap' => Order::TAHAP_FINISHING,
            ])
            ->assertSessionHas('error');
        $this->assertSame(Order::STATUS_DIKERJAKAN, $order->fresh()->status);

        // Alur sah: sketsa -> finishing -> final_file -> selesai
        $this->actingAs($desainer)
            ->patch(route('desainer.tasks.progress', $order), [
                'status' => Order::STATUS_DIKERJAKAN,
                'tahap' => Order::TAHAP_FINISHING,
            ])
            ->assertSessionHas('success');

        $this->actingAs($desainer)
            ->patch(route('desainer.tasks.progress', $order), [
                'status' => Order::STATUS_SELESAI,
                'tahap' => Order::TAHAP_FINAL_FILE,
                'link_hasil' => 'https://drive.google.com/file/d/hasil-final',
            ])
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame(Order::STATUS_SELESAI, $order->status);
        $this->assertSame(Order::TAHAP_FINAL_FILE, $order->tahap);
        $this->assertSame('https://drive.google.com/file/d/hasil-final', $order->link_hasil);
        $this->assertNotNull($order->selesai_pada);

        // Owner bisa memindahkan selesai -> revisi (selesai_pada direset)
        $this->actingAs($owner)
            ->patch(route('assignments.status', $order), [
                'status' => Order::STATUS_REVISI,
                'tahap' => Order::TAHAP_FINISHING,
            ])
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame(Order::STATUS_REVISI, $order->status);
        $this->assertSame(Order::TAHAP_FINISHING, $order->tahap);
        $this->assertNull($order->selesai_pada);
    }

    public function test_designer_only_sees_and_updates_own_orders(): void
    {
        $desainerA = $this->makeUser(User::ROLE_DESAINER);
        $desainerB = $this->makeUser(User::ROLE_DESAINER);

        $orderA = $this->createOrder([
            'desainer_id' => $desainerA->id,
            'judul' => 'Banner Tim Alpha',
            'status' => Order::STATUS_DIKERJAKAN,
            'tahap' => Order::TAHAP_SKETSA,
        ]);
        $orderB = $this->createOrder([
            'desainer_id' => $desainerB->id,
            'judul' => 'Mascot Tim Bravo',
            'status' => Order::STATUS_DIKERJAKAN,
            'tahap' => Order::TAHAP_SKETSA,
        ]);

        $this->actingAs($desainerA)
            ->get(route('desainer.tasks'))
            ->assertOk()
            ->assertSee('Banner Tim Alpha')
            ->assertDontSee('Mascot Tim Bravo');

        // Desainer A dilarang memperbarui tugas milik Desainer B
        $this->actingAs($desainerA)
            ->patch(route('desainer.tasks.progress', $orderB), [
                'status' => Order::STATUS_DIKERJAKAN,
                'tahap' => Order::TAHAP_FINISHING,
            ])
            ->assertForbidden();
    }

    public function test_owner_can_search_filter_and_sort_assignments(): void
    {
        $owner = $this->makeUser(User::ROLE_OWNER);
        $desainer = $this->makeUser(User::ROLE_DESAINER);

        $match = $this->createOrder([
            'kode_order' => 'ORD-MATCH-001',
            'judul' => 'Jersey Phoenix',
            'desainer_id' => $desainer->id,
            'status' => Order::STATUS_DIKERJAKAN,
        ]);
        $other = $this->createOrder([
            'kode_order' => 'ORD-OTHER-002',
            'judul' => 'Thumbnail Vlog',
            'status' => Order::STATUS_ANTRIAN,
        ]);

        $this->actingAs($owner)
            ->get(route('assignments.index', [
                'q' => 'Phoenix',
                'status' => Order::STATUS_DIKERJAKAN,
                'desainer_id' => $desainer->id,
                'sort' => 'deadline_asc',
            ]))
            ->assertOk()
            ->assertSee($match->kode_order)
            ->assertDontSee($other->kode_order);
    }
}
