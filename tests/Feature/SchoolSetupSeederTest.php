<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TuitionPayment;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolSetupSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_core_school_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertEquals(2, SchoolYear::count());
        $this->assertEquals(3, SchoolClass::count());
        $this->assertEquals(4, Teacher::count());
        $this->assertEquals(6, Student::count());
        $this->assertEquals(6, Enrollment::count());
        $this->assertEquals(4, TuitionPayment::count());
        $this->assertDatabaseHas('users', ['email' => 'admin@edumanage.test']);
    }
}
