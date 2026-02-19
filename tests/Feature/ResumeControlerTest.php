<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResumeControllerTest extends TestCase
{
    public function test_resume_page_load_successfully(): void
    {
        $resumeData = [
            'basics' => [
                'name'    => 'Andrei L. Balmores',
                'label'   => 'Software Developer',
                'email'   => 'dreiandmores04@gmail.com',
                'summary' => 'A passionate developer',
                'location' => [
                    'city'   => 'Laoag City',
                    'region' => 'NY'
                ],
                'profiles' => []
            ],
            'work'     => [],
            'skills'   => [],
            'projects' => [],
        ];

        // Fake the storage
        Storage::fake('resumes');
        Storage::disk('resumes')->put('resume.json', json_encode($resumeData));

        $response = $this->get('/');

        $response->assertStatus(200);

        $response->assertSee('Andrei L. Balmores');
        $response->assertSee('Software Developer');
        $response->assertSee('dreiandmores04@gmail.com');
    }
}
