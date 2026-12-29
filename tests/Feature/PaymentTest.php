<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'customer', string $email = 'customer@test.local'): User
    {
        return User::forceCreate([
            'name' => ucfirst($role),
            'email' => $email,
            'password' => 'password123',
            'role' => $role,
        ]);
    }

    private function createRoom(int $price = 250000): Room
    {
        return Room::create([
            'name' => 'Kamar Melati',
            'description' => 'Kamar nyaman',
            'price' => $price,
            'capacity' => 2,
        ]);
    }

    private function createBooking(
        User $user,
        Room $room,
        string $status = 'pending',
        string $checkIn = '2026-12-29',
        string $checkOut = '2026-12-31',
        int $totalPrice = 500000
    ): Booking {
        return Booking::create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'total_price' => $totalPrice,
            'status' => $status,
        ]);
    }

    private function fakePng(string $name = 'bukti.png'): UploadedFile
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_customer_upload_stores_proof_on_private_local_disk(): void
    {
        $localDisk = Storage::fake('local');
        $publicDisk = Storage::fake('public');

        $customer = $this->createUser();
        $booking = $this->createBooking($customer, $this->createRoom());
        $file = $this->fakePng('bukti.png');

        $response = $this->actingAs($customer)
            ->post(route('payments.store', $booking), ['proof' => $file]);

        $response->assertRedirect(route('bookings.show', $booking));

        $payment = Payment::where('booking_id', $booking->id)->firstOrFail();
        $this->assertSame('pending', $payment->status);
        $this->assertSame(500000, $payment->amount);
        $localDisk->assertExists($payment->proof);
        $publicDisk->assertMissing($payment->proof);
    }

    public function test_proof_route_allows_only_owner_and_admin(): void
    {
        Storage::fake('local');

        $owner = $this->createUser('customer', 'owner@test.local');
        $other = $this->createUser('customer', 'other@test.local');
        $admin = $this->createUser('admin', 'admin@test.local');
        $booking = $this->createBooking($owner, $this->createRoom());

        $path = $this->fakePng('bukti.png')->store('payments', 'local');
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'proof' => $path,
            'status' => 'pending',
        ]);

        $this->get(route('payments.proof', $payment))->assertRedirect(route('login'));
        $this->actingAs($other)->get(route('payments.proof', $payment))->assertForbidden();

        $this->actingAs($owner)
            ->get(route('payments.proof', $payment))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->actingAs($admin)
            ->get(route('payments.proof', $payment))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_reupload_after_rejection_replaces_old_private_file(): void
    {
        $localDisk = Storage::fake('local');

        $customer = $this->createUser();
        $booking = $this->createBooking($customer, $this->createRoom());

        $oldPath = $this->fakePng('lama.png')->store('payments', 'local');
        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'proof' => $oldPath,
            'status' => 'rejected',
        ]);

        $newFile = $this->fakePng('baru.png');
        $this->actingAs($customer)
            ->post(route('payments.store', $booking), ['proof' => $newFile])
            ->assertRedirect(route('bookings.show', $booking));

        $payment = $booking->payment()->firstOrFail();
        $this->assertSame('pending', $payment->status);
        $this->assertNotSame($oldPath, $payment->proof);
        $localDisk->assertMissing($oldPath);
        $localDisk->assertExists($payment->proof);
    }

    public function test_upload_rejects_disguised_invalid_mime_file(): void
    {
        Storage::fake('local');

        $customer = $this->createUser();
        $booking = $this->createBooking($customer, $this->createRoom());
        $fake = UploadedFile::fake()->create('bukti.jpg', 10, 'text/plain');

        $this->actingAs($customer)
            ->post(route('payments.store', $booking), ['proof' => $fake])
            ->assertSessionHasErrors('proof');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_database_enforces_unique_booking_id_on_payments(): void
    {
        $customer = $this->createUser();
        $booking = $this->createBooking($customer, $this->createRoom());

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => 500000,
            'proof' => 'payments/a.png',
            'status' => 'pending',
        ]);

        $this->expectException(QueryException::class);

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => 500000,
            'proof' => 'payments/b.png',
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_confirm_pending_payment_on_pending_booking(): void
    {
        $customer = $this->createUser();
        $admin = $this->createUser('admin', 'admin@test.local');
        $booking = $this->createBooking($customer, $this->createRoom());

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'proof' => 'payments/a.png',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.payments.confirm', $payment))
            ->assertSessionHas('success');

        $this->assertSame('confirmed', $payment->fresh()->status);
        $this->assertSame('paid', $booking->fresh()->status);
    }

    public function test_admin_cannot_confirm_payment_for_cancelled_booking_but_can_reject(): void
    {
        $customer = $this->createUser();
        $admin = $this->createUser('admin', 'admin@test.local');
        $booking = $this->createBooking($customer, $this->createRoom(), 'cancelled');

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'proof' => 'payments/a.png',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('Booking cancelled', false)
            ->assertSee(route('admin.payments.reject', $payment), false)
            ->assertDontSee(route('admin.payments.confirm', $payment), false);

        $this->actingAs($admin)
            ->patch(route('admin.payments.confirm', $payment))
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertSame('cancelled', $booking->fresh()->status);

        $this->actingAs($admin)
            ->patch(route('admin.payments.reject', $payment))
            ->assertSessionHas('success', 'Pembayaran ditolak.');

        $this->assertSame('rejected', $payment->fresh()->status);
        $this->assertSame('cancelled', $booking->fresh()->status);

        $this->actingAs($admin)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('Ditolak', false)
            ->assertSee('CANCELLED', false)
            ->assertSee('Selesai', false);
    }

    public function test_admin_cannot_confirm_payment_with_mismatched_amount(): void
    {
        $customer = $this->createUser();
        $admin = $this->createUser('admin', 'admin@test.local');
        $booking = $this->createBooking($customer, $this->createRoom(), 'pending', '2026-12-29', '2026-12-31', 500000);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => 400000,
            'proof' => 'payments/a.png',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.payments.confirm', $payment))
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertSame('pending', $booking->fresh()->status);
    }

    public function test_admin_cannot_confirm_payment_when_overlapping_paid_booking_exists(): void
    {
        $customer1 = $this->createUser('customer', 'c1@test.local');
        $customer2 = $this->createUser('customer', 'c2@test.local');
        $admin = $this->createUser('admin', 'admin@test.local');
        $room = $this->createRoom();

        $this->createBooking($customer1, $room, 'paid', '2026-12-29', '2026-12-31', 500000);
        $pendingBooking = $this->createBooking($customer2, $room, 'pending', '2026-12-30', '2027-01-01', 500000);

        $payment = Payment::create([
            'booking_id' => $pendingBooking->id,
            'amount' => 500000,
            'proof' => 'payments/overlap.png',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.payments.confirm', $payment))
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertSame('pending', $pendingBooking->fresh()->status);
    }

    public function test_payment_views_use_private_proof_route_and_png_qris_download(): void
    {
        $customer = $this->createUser();
        $admin = $this->createUser('admin', 'admin@test.local');
        $booking = $this->createBooking($customer, $this->createRoom());

        $this->actingAs($customer)
            ->get(route('payments.create', $booking))
            ->assertOk()
            ->assertSee('download="qris-homestay.png"', false)
            ->assertDontSee('download="qris-homestay.jpg"', false);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'proof' => 'payments/view.png',
            'status' => 'pending',
        ]);

        $this->actingAs($customer)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee(route('payments.proof', $payment), false)
            ->assertDontSee('storage/payments/view.png', false);

        $this->actingAs($admin)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('<span class="fw-semibold">#' . $booking->id . '</span>', false)
            ->assertSee('Detail Booking', false)
            ->assertSee('Lihat Detail', false)
            ->assertSee(route('bookings.show', $booking), false)
            ->assertDontSee('<th>Jumlah</th>', false)
            ->assertDontSee('<th>Bukti</th>', false)
            ->assertDontSee('storage/payments/view.png', false);

        $this->actingAs($admin)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee(route('payments.proof', $payment), false)
            ->assertDontSee('storage/payments/view.png', false);
    }

    public function test_receptionist_key_instruction_shows_only_to_customer_when_paid_and_confirmed(): void
    {
        $customer = $this->createUser();
        $admin = $this->createUser('admin', 'admin@test.local');
        $booking = $this->createBooking($customer, $this->createRoom(), 'pending');
        $instruction = 'Tunjukkan detail booking ini ke resepsionis untuk mendapatkan kunci kamar.';

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'proof' => 'payments/key.png',
            'status' => 'pending',
        ]);

        // Pending: instruksi belum tampil
        $this->actingAs($customer)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertDontSee($instruction, false);

        // Paid & confirmed: tampil untuk customer, tidak tampil untuk admin
        $booking->update(['status' => 'paid']);
        $payment->update(['status' => 'confirmed']);

        $this->actingAs($customer)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee($instruction, false);

        $this->actingAs($admin)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertDontSee($instruction, false);
    }
}

