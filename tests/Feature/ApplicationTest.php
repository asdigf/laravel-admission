<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_application_with_valid_gmail()
    {
        $response = $this->post('/applications', [
            'applicant_name' => 'Nguyen Van A',
            'email' => 'vana@gmail.com',
            'programme' => 'CNPM',
            'intake' => '2025',
            'payment_status' => 'unpaid',
        ]);

        $response->assertRedirect('/applications');
        $this->assertDatabaseHas('applications', [
            'email' => 'vana@gmail.com'
        ]);
    }

    /** @test */
    public function it_rejects_invalid_email_domain()
    {
        $response = $this->post('/applications', [
            'applicant_name' => 'Nguyen Van B',
            'email' => 'vana@yahoo.com', 
            'programme' => 'CNPM',
            'intake' => '2025',
            'payment_status' => 'unpaid',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function it_requires_unique_email()
    {
        Application::create([
            'application_id' => 'APP-2025-0001',
            'applicant_name' => 'Nguyen Van C',
            'email' => 'vana@gmail.com',
            'programme' => 'CNPM',
            'intake' => '2025',
            'status' => 'Submitted',
            'payment_status' => 'unpaid'
        ]);

        $response = $this->post('/applications', [
            'applicant_name' => 'Nguyen Van D',
            'email' => 'vana@gmail.com', 
            'programme' => 'CNPM',
            'intake' => '2025',
            'payment_status' => 'paid',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
