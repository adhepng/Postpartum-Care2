<?php

namespace Tests\Feature;

use App\Models\Professional;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class PaymentVerificationTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(string $role, array $overrides = []): User
    {
        $suffix = Str::lower(Str::random(8));

        return User::create(array_merge([
            'name' => 'Pengguna ' . $suffix,
            'email' => "{$role}-{$suffix}@example.test",
            'password' => 'password123',
            'role' => $role,
        ], $overrides));
    }

    public function test_new_consultation_payment_waits_for_admin_verification(): void
    {
        $pro = $this->makeUser('pro');
        $professional = Professional::create([
            'user_id' => $pro->id,
            'name' => 'Mitra ' . Str::random(5),
            'specialization' => 'Psikolog Klinis Perinatal',
            'license' => 'SIP: 1029/PSI/2020',
            'fee_label' => 'Rp 200.000 / sesi',
            'fee_amount' => 200000,
            'verified' => true,
            'availability' => Professional::defaultAvailability(),
        ]);
        $mother = $this->makeUser('ibu');
        $admin = $this->makeUser('admin');

        $created = $this->actingAs($mother)->postJson('/api/consultations', [
            'professional_id' => $professional->id,
            'date' => now()->addDay()->toDateString(),
            'time' => '10:00',
            'media' => 'Google Meet (Panggilan Video)',
            'notes' => 'Butuh sesi konsultasi.',
            'payment_method' => 'Transfer Bank BCA',
            'payment_detail' => 'VA BCA 8808123456789',
        ]);

        $created->assertCreated()
            ->assertJsonPath('paymentStatus', 'Menunggu Verifikasi')
            ->assertJsonPath('paymentAmount', 200000)
            ->assertJsonPath('paidAt', null);

        $consultationId = $created->json('id');

        $this->actingAs($mother)->getJson('/api/admin/payments')->assertForbidden();

        $this->actingAs($admin)->getJson('/api/admin/payments')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $consultationId,
                'paymentStatus' => 'Menunggu Verifikasi',
                'orderId' => $created->json('orderId'),
            ]);

        $this->actingAs($admin)->patchJson("/api/admin/payments/{$consultationId}/verify")
            ->assertOk()
            ->assertJsonPath('payment.paymentStatus', 'Dibayar');

        $this->assertNotNull($created->json('id'));
        $this->assertDatabaseHas('consultations', [
            'id' => $consultationId,
            'payment_status' => 'Dibayar',
        ]);

        $this->actingAs($admin)->patchJson("/api/admin/payments/{$consultationId}/verify")
            ->assertOk()
            ->assertJsonPath('payment.paymentStatus', 'Menunggu Verifikasi')
            ->assertJsonPath('payment.paidAt', null);
    }
}
