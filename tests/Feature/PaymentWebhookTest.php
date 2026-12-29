<?php

namespace Tests\Feature;

use App\Enum\OrderStatus;
use App\Events\PaymentConfirmed;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class PaymentWebhookTest extends TestCase
{
    use DatabaseMigrations;

    private string $webhookSecret = 'test-webhook-secret-for-automated-tests';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.telebirr.webhook_secret' => $this->webhookSecret,
        ]);
    }

    public function test_payment_webhook_confirms_a_valid_payment(): void
    {
        Event::fake([PaymentConfirmed::class]);

        $order = $this->createOrder();

        $payload = [
            'reference' => 'TELEBIRR-TEST-001',
            'order_id' => $order->id,
            'amount' => 1000,
            'gateway' => 'telebirr',
        ];

        $response = $this->sendWebhook($payload);

        $response->assertOk()
            ->assertJsonPath('message', 'Payment confirmed successfully.')
            ->assertJsonPath('data.reference', 'TELEBIRR-TEST-001')
            ->assertJsonPath('data.status', 'paid');

        $this->assertDatabaseHas('payment_transactions', [
            'order_id' => $order->id,
            'reference' => 'TELEBIRR-TEST-001',
            'amount' => 1000,
            'status' => 'paid',
        ]);

        Event::assertDispatchedTimes(PaymentConfirmed::class, 1);
    }

    public function test_duplicate_webhook_does_not_create_duplicate_payment_or_event(): void
    {
        Event::fake([PaymentConfirmed::class]);

        $order = $this->createOrder();

        $payload = [
            'reference' => 'TELEBIRR-TEST-002',
            'order_id' => $order->id,
            'amount' => 1000,
            'gateway' => 'telebirr',
        ];

        $firstResponse = $this->sendWebhook($payload);
        $firstResponse->assertOk();

        $secondResponse = $this->sendWebhook($payload);
        $secondResponse->assertOk();

        $this->assertDatabaseCount('payment_transactions', 1);

        $this->assertDatabaseHas('payment_transactions', [
            'order_id' => $order->id,
            'reference' => 'TELEBIRR-TEST-002',
            'status' => 'paid',
        ]);

        Event::assertDispatchedTimes(PaymentConfirmed::class, 1);
    }

    public function test_payment_webhook_rejects_an_incorrect_amount(): void
    {
        Event::fake([PaymentConfirmed::class]);

        $order = $this->createOrder();

        $payload = [
            'reference' => 'TELEBIRR-TEST-003',
            'order_id' => $order->id,
            'amount' => 500,
            'gateway' => 'telebirr',
        ];

        $response = $this->sendWebhook($payload);

        $response->assertStatus(409)
            ->assertJsonPath(
                'error.code',
                'PAYMENT_AMOUNT_MISMATCH'
            );

        $this->assertDatabaseCount('payment_transactions', 0);

        Event::assertNotDispatched(PaymentConfirmed::class);
    }

    private function createOrder(): Order
    {
        $customer = User::factory()->create();

        $restaurant = Restaurant::create([
            'name' => 'Test Restaurant',
            'address' => 'Hawassa',
        ]);

        return Order::create([
            'user_id' => $customer->id,
            'restaurant_id' => $restaurant->id,
            'status' => OrderStatus::Placed,
            'delivery_area' => 'Hawassa',
            'total_amount' => 1000,
        ]);
    }

    private function sendWebhook(array $payload)
    {
        $content = json_encode($payload, JSON_THROW_ON_ERROR);

        $signature = hash_hmac(
            'sha256',
            $content,
            $this->webhookSecret
        );

        return $this->withHeader(
            'X-Webhook-Signature',
            $signature
        )->postJson('/api/v1/webhooks/telebirr', $payload);
    }
}
