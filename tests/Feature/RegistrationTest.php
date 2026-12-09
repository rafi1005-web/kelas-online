<?php

namespace Tests\Feature;

use App\Enums\CourseStatus;
use App\Mail\RegistrationConfirmation;
use App\Models\Category;
use App\Models\Course;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function makeCourse(string $title, CourseStatus $status = CourseStatus::Published): Course
    {
        $category = Category::firstOrCreate(['slug' => 'web'], ['name' => 'Web']);

        return Course::create([
            'category_id' => $category->id,
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title),
            'description' => 'Deskripsi kelas.',
            'instructor' => 'Budi',
            'price' => 0,
            'status' => $status,
        ]);
    }

    private function payload(string $email = 'rafi@example.com'): array
    {
        return ['name' => 'Rafi', 'email' => $email, 'phone' => '081234567890'];
    }

    public function test_visitor_can_register_and_receives_confirmation_email(): void
    {
        Mail::fake();
        $course = $this->makeCourse('Kelas Laravel');

        $this->post(route('courses.register', $course), $this->payload())
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('registrations', [
            'course_id' => $course->id,
            'email' => 'rafi@example.com',
            'status' => 'pending',
        ]);

        Mail::assertSent(RegistrationConfirmation::class);
    }

    public function test_same_email_cannot_register_twice_in_the_same_course(): void
    {
        $course = $this->makeCourse('Kelas Laravel');

        $this->post(route('courses.register', $course), $this->payload());
        $this->post(route('courses.register', $course), $this->payload())
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_same_email_can_register_in_a_different_course(): void
    {
        $first = $this->makeCourse('Kelas Laravel');
        $second = $this->makeCourse('Kelas Docker');

        $this->post(route('courses.register', $first), $this->payload());
        $this->post(route('courses.register', $second), $this->payload())
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('registrations', 2);
    }

    public function test_draft_course_is_not_visible_to_visitors(): void
    {
        $draft = $this->makeCourse('Kelas Draft', CourseStatus::Draft);

        $this->get(route('courses.show', $draft))->assertNotFound();
    }

    public function test_admin_pages_require_login_and_export_returns_csv(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));

        $course = $this->makeCourse('Kelas Laravel');
        Registration::create($this->payload() + ['course_id' => $course->id]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('admin.registrations.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('rafi@example.com', $response->streamedContent());
    }
}