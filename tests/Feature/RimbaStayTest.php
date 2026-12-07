<?php

namespace Tests\Feature;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\Cabin;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RimbaStayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render_successfully(): void
    {
        $cabin = Cabin::firstOrFail();

        $this->get('/')->assertOk()->assertSee('RimbaStay');
        $this->get('/cabins')->assertOk()->assertSee($cabin->name);
        $this->get('/cabins/'.$cabin->slug)->assertOk()->assertSee($cabin->name);
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_guest_can_register_and_login(): void
    {
        $response = $this->post('/register', [
            'name' => 'Tamu Baru',
            'email' => 'tamubaru@example.com',
            'phone' => '081234567899',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('cabins.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'tamubaru@example.com',
            'role' => 'guest',
        ]);
    }

    public function test_live_voucher_check_endpoint(): void
    {
        $this->getJson('/vouchers/check?code=RIMBA15&subtotal=2000000')
            ->assertOk()
            ->assertJson([
                'valid' => true,
                'code' => 'RIMBA15',
                'discount_amount' => 300000,
            ]);

        $this->getJson('/vouchers/check?code=INVALID99&subtotal=2000000')
            ->assertStatus(404)
            ->assertJson(['valid' => false]);
    }

    public function test_full_booking_double_booking_prevention_payment_and_review_flow(): void
    {
        Storage::fake('public');

        $guest = User::where('email', 'budi@example.com')->firstOrFail();
        $admin = User::where('email', 'admin@rimbastay.com')->firstOrFail();
        $cabin = Cabin::where('slug', 'pinus-canopy-cabin')->firstOrFail();
        $addon = Addon::where('name', 'Private BBQ & Bonfire Kit')->firstOrFail();
        $voucher = Voucher::where('code', 'ECO200')->firstOrFail();

        $checkIn = now()->addDays(20)->toDateString();
        $checkOut = now()->addDays(22)->toDateString(); // 2 nights

        // 1. Guest creates booking with add-on and voucher
        $response = $this->actingAs($guest)->post(route('bookings.store', $cabin->slug), [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests_count' => 2,
            'addons' => [$addon->id],
            'voucher_code' => $voucher->code,
            'special_request' => 'Minta kayu bakar tambahan.',
        ]);

        $booking = Booking::where('user_id', $guest->id)
            ->where('cabin_id', $cabin->id)
            ->whereDate('check_in', $checkIn)
            ->firstOrFail();

        $response->assertRedirect(route('bookings.payment', $booking->booking_code));
        $this->assertEquals(2, $booking->total_nights);
        $this->assertEquals(1900000, $booking->cabin_subtotal);
        $this->assertEquals(320000, $booking->addons_subtotal);
        $this->assertEquals(200000, $booking->discount_amount);
        $this->assertEquals(2020000, $booking->total_price);
        $this->assertEquals('pending_payment', $booking->status);

        // 2. Smart availability search excludes this cabin for overlapping dates
        $this->get(route('cabins.index', ['check_in' => $checkIn, 'check_out' => $checkOut]))
            ->assertOk()
            ->assertDontSee($cabin->name);

        // 3. Double-booking attempt on overlapping dates is blocked
        $this->actingAs($guest)->post(route('bookings.store', $cabin->slug), [
            'check_in' => now()->addDays(21)->toDateString(),
            'check_out' => now()->addDays(23)->toDateString(),
            'guests_count' => 2,
        ])->assertSessionHas('error');

        // 4. Guest uploads payment proof
        $file = UploadedFile::fake()->image('bukti-transfer.jpg');
        $this->actingAs($guest)
            ->post(route('bookings.payment.upload', $booking->booking_code), [
                'payment_proof' => $file,
            ])
            ->assertRedirect(route('bookings.index'));

        $booking->refresh();
        $this->assertEquals('waiting_verification', $booking->status);
        $this->assertNotNull($booking->payment_proof);

        // 5. Guest cannot access Admin panel
        $this->actingAs($guest)->get(route('admin.dashboard'))->assertForbidden();

        // 6. Admin verifies payment -> Confirmed -> Checked-In -> Checked-Out
        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $booking), ['status' => 'confirmed'])
            ->assertRedirect();

        $this->actingAs($guest)
            ->get(route('bookings.voucher', $booking->booking_code))
            ->assertOk()
            ->assertSee($booking->booking_code);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $booking), ['status' => 'checked_out'])
            ->assertRedirect();

        // 7. Guest submits verified review after checked_out
        $this->actingAs($guest)
            ->post(route('reviews.store', $booking->booking_code), [
                'rating' => 5,
                'comment' => 'Pengalaman luar biasa menginap di hutan pinus RimbaStay!',
            ])
            ->assertRedirect(route('bookings.index'));

        $this->assertDatabaseHas('reviews', [
            'booking_id' => $booking->id,
            'rating' => 5,
        ]);
    }

    public function test_admin_pages_and_crud_work(): void
    {
        $admin = User::where('email', 'admin@rimbastay.com')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cabins.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cabins.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.addons.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.vouchers.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();

        // Create a new cabin via Admin
        $this->actingAs($admin)->post(route('admin.cabins.store'), [
            'name' => 'Anggrek Hill Cabin',
            'category' => 'Forest Cabin',
            'price_per_night' => 1100000,
            'max_guests' => 2,
            'size_sqm' => 40,
            'view_type' => 'Bukit Anggrek',
            'description' => 'Kabin baru yang nyaman untuk relaksasi.',
            'facilities_text' => 'Wi-Fi, Air Hangat, Teras',
            'is_active' => 1,
        ])->assertRedirect(route('admin.cabins.index'));

        $this->assertDatabaseHas('cabins', [
            'name' => 'Anggrek Hill Cabin',
            'slug' => 'anggrek-hill-cabin',
        ]);
    }
}
