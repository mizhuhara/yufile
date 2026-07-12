<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_loads_successfully(): void
    {
        $this->get('/contact')->assertStatus(200);
    }

    public function test_user_can_submit_contact_form(): void
    {
        $response = $this->post('/contact', [
            'name'    => 'John Doe',
            'email'   => 'john@example.com',
            'subject' => 'Test Subject',
            'message' => 'This is a test message with at least 10 characters.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', [
            'email'   => 'john@example.com',
            'subject' => 'Test Subject',
        ]);
    }

    public function test_contact_fails_without_required_fields(): void
    {
        $response = $this->post('/contact', []);

        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_contact_fails_with_invalid_email(): void
    {
        $response = $this->post('/contact', [
            'name'    => 'John',
            'email'   => 'not-an-email',
            'subject' => 'Test',
            'message' => 'Valid message here.',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_contact_fails_with_too_short_message(): void
    {
        $response = $this->post('/contact', [
            'name'    => 'John',
            'email'   => 'john@example.com',
            'subject' => 'Test',
            'message' => 'Short',
        ]);

        $response->assertSessionHasErrors('message');
    }

    public function test_contact_record_is_initially_unread(): void
    {
        $this->post('/contact', [
            'name'    => 'Jane Doe',
            'email'   => 'jane@example.com',
            'subject' => 'Inquiry',
            'message' => 'This is my inquiry message text.',
        ]);

        $contact = Contact::where('email', 'jane@example.com')->first();
        $this->assertNotNull($contact);
        $this->assertEquals('unread', $contact->status);
    }
}
