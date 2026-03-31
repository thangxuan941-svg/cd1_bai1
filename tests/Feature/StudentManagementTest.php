<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_page_can_display_and_search_students(): void
    {
        Student::create([
            'name' => 'Nguyen Van An',
            'major' => 'Cong nghe thong tin',
            'email' => 'an@example.com',
        ]);

        Student::create([
            'name' => 'Tran Thi Binh',
            'major' => 'Ke toan',
            'email' => 'binh@example.com',
        ]);

        $response = $this->get('/students?search=Nguyen&sort=asc');

        $response->assertOk();
        $response->assertSee('Nguyen Van An');
        $response->assertDontSee('Tran Thi Binh');
    }

    public function test_a_student_can_be_created_with_valid_data(): void
    {
        $response = $this->post('/students', [
            'name' => 'Le Minh Chau',
            'major' => 'Marketing',
            'email' => 'chau@example.com',
        ]);

        $response->assertRedirect('/students');
        $this->assertDatabaseHas('students', [
            'email' => 'chau@example.com',
        ]);
    }
}
