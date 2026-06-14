<?php

namespace Tests\Feature;

use App\Mail\ContactSubmitted;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    public function test_contact_form_sends_email_successfully(): void
    {
        Mail::fake();

        $response = $this->postJson('/contact', [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '1234567890',
            'message' => 'Hello, I would like to quote some hotel sheets.',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'message' => '¡Consulta enviada con éxito!',
        ]);

        Mail::assertSent(ContactSubmitted::class, function (ContactSubmitted $mail) {
            return $mail->hasTo('trapoflores.83@gmail.com') &&
                   $mail->hasTo('sadriahuerta.89@gmail.com') &&
                   $mail->hasTo('blender.webservices@gmail.com') &&
                   $mail->data['name'] === 'John Doe' &&
                   $mail->data['email'] === 'john.doe@example.com' &&
                   $mail->data['phone'] === '1234567890' &&
                   $mail->data['message'] === 'Hello, I would like to quote some hotel sheets.';
        });
    }

    public function test_contact_form_validation(): void
    {
        Mail::fake();

        // Missing required fields
        $response = $this->postJson('/contact', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email', 'message']);

        Mail::assertNothingSent();
    }
}
