<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_student_can_be_created_viewed_updated_and_deleted(): void
    {
        $studentData = $this->validStudentData();

        $response = $this->post(route('students.store'), $studentData);

        $student = Student::query()->firstOrFail();
        $response->assertRedirectToRoute('students.show', $student);
        $this->assertDatabaseHas('students', ['nis' => $studentData['nis'], 'name' => $studentData['name']]);
        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee($studentData['name'])
            ->assertSee($studentData['address']);

        $updatedData = $this->validStudentData([
            'name' => 'Nama Siswa Diperbarui',
            'nis' => 'XI-RPL-0099',
        ]);

        $this->get(route('students.edit', $student))
            ->assertOk()
            ->assertSee('Ubah data siswa');

        $this->put(route('students.update', $student), $updatedData)
            ->assertRedirectToRoute('students.show', $student);
        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Nama Siswa Diperbarui']);

        $this->delete(route('students.destroy', $student))
            ->assertRedirectToRoute('students.index');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_students_can_be_searched_by_name_nis_email_or_phone(): void
    {
        Student::factory()->create([
            'nis' => 'XI-RPL-1001',
            'name' => 'Alya Putri',
            'email' => 'alya@example.test',
            'phone' => '081234567801',
        ]);
        Student::factory()->create([
            'nis' => 'XI-RPL-1002',
            'name' => 'Bima Pratama',
            'email' => 'bima@example.test',
            'phone' => '081234567802',
        ]);

        $this->get(route('students.index', ['search' => 'Alya']))
            ->assertOk()
            ->assertSee('Alya Putri')
            ->assertDontSee('Bima Pratama');

        $this->get(route('students.index', ['search' => 'XI-RPL-1002']))
            ->assertOk()
            ->assertSee('Bima Pratama')
            ->assertDontSee('Alya Putri');
    }

    public function test_student_input_is_validated_for_required_and_unique_fields(): void
    {
        Student::factory()->create([
            'nis' => 'XI-RPL-1001',
            'email' => 'alya@example.test',
        ]);

        $this->from(route('students.create'))
            ->post(route('students.store'), $this->validStudentData([
                'nis' => 'XI-RPL-1001',
                'email' => 'alya@example.test',
                'gender' => 'Unknown',
            ]))
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors(['nis', 'email', 'gender']);

        $this->from(route('students.create'))
            ->post(route('students.store'), [])
            ->assertSessionHasErrors([
                'nis',
                'name',
                'gender',
                'birth_place',
                'birth_date',
                'address',
                'phone',
                'email',
            ]);
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function validStudentData(array $overrides = []): array
    {
        return array_merge([
            'nis' => 'XI-RPL-0001',
            'name' => 'Alya Putri',
            'gender' => 'Perempuan',
            'birth_place' => 'Bandung',
            'birth_date' => '2009-04-12',
            'address' => 'Jalan Merdeka nomor 10',
            'phone' => '081234567890',
            'email' => 'alya.putri@example.test',
        ], $overrides);
    }
}
