<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    private function invoice(array $attributes = []): Invoice
    {
        $client = Client::create(['name' => 'Acme', 'email' => 'billing@example.com']);

        return Invoice::create($attributes + [
            'client_id'  => $client->id,
            'status'     => 'sent',
            'issue_date' => now(),
            'due_date'   => now()->addDays(30),
            'tax_rate'   => 18,
        ]);
    }

    private function addItem(Invoice $invoice, float $quantity = 2, float $price = 500): void
    {
        $invoice->items()->create(['description' => 'Work', 'quantity' => $quantity, 'unit_price' => $price]);
    }

    public function test_totals_include_tax_discount_and_retention(): void
    {
        $invoice = $this->invoice(['discount' => 50, 'apply_retention' => true]);
        $this->addItem($invoice);

        $invoice->refresh();
        $this->assertEquals(1000, $invoice->subtotal);
        $this->assertEquals(180, $invoice->tax_amount);
        $this->assertEquals(100, $invoice->retention_amount);
        $this->assertEquals(1030, $invoice->total);
    }

    public function test_invoice_is_paid_only_when_payments_cover_the_total(): void
    {
        $invoice = $this->invoice();
        $this->addItem($invoice);

        $invoice->payments()->create(['amount' => 500, 'payment_date' => now()]);
        $this->assertSame('sent', $invoice->refresh()->status);

        $invoice->payments()->create(['amount' => 680, 'payment_date' => now()]);
        $this->assertSame('paid', $invoice->refresh()->status);
    }

    public function test_only_sent_invoices_past_their_due_date_become_overdue(): void
    {
        $late  = $this->invoice(['due_date' => now()->subDay()]);
        $draft = $this->invoice(['due_date' => now()->subDay(), 'status' => 'draft']);
        $today = $this->invoice(['due_date' => now()]);

        $this->artisan('invoices:mark-overdue')->assertSuccessful();

        $this->assertSame('overdue', $late->refresh()->status);
        $this->assertSame('draft', $draft->refresh()->status);
        $this->assertSame('sent', $today->refresh()->status);
    }

    public function test_recurring_billing_creates_one_invoice_per_cycle(): void
    {
        Mail::fake();
        $invoice = $this->invoice(['auto_send' => true, 'billing_cycle' => 'monthly', 'next_send_at' => now()->subMinute()]);
        $this->addItem($invoice);

        $this->artisan('invoices:send-scheduled')->assertSuccessful();
        $this->assertSame(2, Invoice::count());

        $this->travel(32)->days();
        $this->artisan('invoices:send-scheduled')->assertSuccessful();
        $this->assertSame(3, Invoice::count());
    }

    public function test_a_deleted_invoice_number_is_not_reused(): void
    {
        $first = $this->invoice();
        $first->delete();

        $this->assertNotSame($first->invoice_number, $this->invoice()->invoice_number);
    }

    public function test_signed_out_visitors_are_sent_to_login_for_pdfs(): void
    {
        $invoice = $this->invoice();

        $this->get(route('invoices.pdf', $invoice))->assertRedirect('/admin/login');
    }
}
