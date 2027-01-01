<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ArahKuliahTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_protected_routes(): void
    {
        $this->get('/chat')->assertRedirect('/login');
        $this->get('/admin/students')->assertRedirect('/login');
    }

    public function test_student_can_register_and_is_assigned_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siti Mahasiswa',
            'email' => 'siti@arahkuliah.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login', absolute: false));
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'siti@arahkuliah.test',
            'role' => 'user',
        ]);
    }

    public function test_login_valid_and_invalid_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Invalid password
        $this->post('/login', [
            'email' => 'mahasiswa@arahkuliah.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Valid student login
        $this->post('/login', [
            'email' => 'mahasiswa@arahkuliah.test',
            'password' => 'password',
        ])->assertRedirect(route('chat.index', absolute: false));
        $this->assertAuthenticated();

        // Logout
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // Valid admin login
        $this->post('/login', [
            'email' => 'admin@arahkuliah.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.students.index', absolute: false));
    }

    public function test_check_role_middleware_separates_admin_and_user(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = User::where('email', 'mahasiswa@arahkuliah.test')->firstOrFail();
        $admin = User::where('email', 'admin@arahkuliah.test')->firstOrFail();

        $this->actingAs($student)->get('/chat')->assertOk();
        $this->actingAs($student)->get('/admin/students')->assertForbidden();

        $this->actingAs($admin)->get('/admin/students')->assertOk();
        $this->actingAs($admin)->get('/chat')->assertForbidden();
    }

    public function test_admin_can_crud_students_and_validation_works(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@arahkuliah.test')->firstOrFail();

        // Validation error on empty create
        $this->actingAs($admin)
            ->post('/admin/students', [])
            ->assertSessionHasErrors(['name', 'email', 'password']);

        // Create student
        $this->actingAs($admin)
            ->post('/admin/students', [
                'name' => 'Andi Baru',
                'email' => 'andi@arahkuliah.test',
                'password' => 'password123',
            ])
            ->assertRedirect(route('admin.students.index'));

        $student = User::where('email', 'andi@arahkuliah.test')->firstOrFail();
        $this->assertSame('user', $student->role);

        // Read student on index (only role = user)
        $this->actingAs($admin)
            ->get('/admin/students')
            ->assertOk()
            ->assertSee('Andi Baru')
            ->assertViewHas('students', fn ($students) => $students->every(fn ($s) => $s->role === 'user'));

        // Update student
        $this->actingAs($admin)
            ->put("/admin/students/{$student->id}", [
                'name' => 'Andi Updated',
                'email' => 'andi.updated@arahkuliah.test',
                'password' => '',
            ])
            ->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'name' => 'Andi Updated',
            'email' => 'andi.updated@arahkuliah.test',
        ]);

        // Delete student
        $this->actingAs($admin)
            ->delete("/admin/students/{$student->id}")
            ->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseMissing('users', ['id' => $student->id]);
    }

    public function test_student_cannot_access_profile_and_admin_cannot_delete_or_update_self_or_other_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        $student = User::where('email', 'mahasiswa@arahkuliah.test')->firstOrFail();
        $admin = User::where('email', 'admin@arahkuliah.test')->firstOrFail();
        $otherAdmin = User::create([
            'name' => 'Admin Kedua',
            'email' => 'admin2@arahkuliah.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        // Mahasiswa dilarang mengakses pengaturan profil
        $this->actingAs($student)->get('/profile')->assertForbidden();
        $this->actingAs($student)->patch('/profile', ['name' => 'X', 'email' => 'x@test.com'])->assertForbidden();
        $this->actingAs($student)->delete('/profile', ['password' => 'password'])->assertStatus(405);
        $this->actingAs($student)->get('/chat')->assertDontSee(route('profile.edit'));

        // Admin tidak melihat form hapus akun di /profile
        $this->actingAs($admin)->get('/profile')->assertOk()->assertDontSee('Delete Account');
        $this->actingAs($admin)->delete('/profile', ['password' => 'password'])->assertStatus(405);

        // Admin tidak bisa hapus/ubah dirinya sendiri maupun sesama Admin
        $this->actingAs($admin)
            ->delete("/admin/students/{$admin->id}")
            ->assertRedirect(route('admin.students.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->put("/admin/students/{$otherAdmin->id}", [
                'name' => 'Diubah',
                'email' => 'admin2@arahkuliah.test',
            ])
            ->assertRedirect(route('admin.students.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id, 'name' => 'Admin Kedua']);

        $this->actingAs($admin)
            ->delete("/admin/students/{$otherAdmin->id}")
            ->assertRedirect(route('admin.students.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
    }

    public function test_student_can_send_chat_to_groq_and_search_filter_and_delete_session(): void
    {
        $this->seed(DatabaseSeeder::class);
        $student = User::where('email', 'mahasiswa@arahkuliah.test')->firstOrFail();
        $categories = Category::orderBy('id')->get();
        $catTime = $categories->firstWhere('name', 'Manajemen Waktu');
        $catUas = $categories->firstWhere('name', 'Persiapan UAS');

        // Empty message validation
        $this->actingAs($student)
            ->post('/chat/send', ['message' => ''])
            ->assertSessionHasErrors('message');

        // Create two sessions
        $this->actingAs($student)
            ->post('/chat/session', [
                'title' => 'Konsultasi Pomodoro',
                'category_id' => $catTime->id,
            ])
            ->assertRedirect();

        $sessionTime = ChatSession::where('title', 'Konsultasi Pomodoro')->firstOrFail();

        $sessionUas = ChatSession::create([
            'user_id' => $student->id,
            'category_id' => $catUas->id,
            'title' => 'Persiapan UAS Basis Data',
        ]);

        // Mock Groq API
        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Gunakan teknik Pomodoro 25 menit fokus dan 5 menit istirahat.',
                        ],
                    ],
                ],
            ], 200),
        ]);

        // Send message
        $this->actingAs($student)
            ->post('/chat/send', [
                'session_id' => $sessionTime->id,
                'message' => 'Bagaimana cara mengatur jadwal kuliah?',
            ])
            ->assertRedirect(route('chat.index', ['session_id' => $sessionTime->id]));

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.groq.com/openai/v1/chat/completions'
                && $request['model'] === env('GROQ_MODEL', 'openai/gpt-oss-120b')
                && $request['messages'][0]['role'] === 'system';
        });

        $this->assertDatabaseHas('chat_messages', [
            'chat_session_id' => $sessionTime->id,
            'sender' => 'user',
            'message' => 'Bagaimana cara mengatur jadwal kuliah?',
        ]);

        $this->assertDatabaseHas('chat_messages', [
            'chat_session_id' => $sessionTime->id,
            'sender' => 'ai',
            'message' => 'Gunakan teknik Pomodoro 25 menit fokus dan 5 menit istirahat.',
        ]);

        // Search & Filter
        $this->actingAs($student)
            ->get('/chat?search=Pomodoro&category_id='.$catTime->id)
            ->assertOk()
            ->assertSee('Konsultasi Pomodoro')
            ->assertDontSee('Persiapan UAS Basis Data');

        // Delete session
        $this->actingAs($student)
            ->delete("/chat/session/{$sessionTime->id}")
            ->assertRedirect(route('chat.index'));

        $this->assertDatabaseMissing('chat_sessions', ['id' => $sessionTime->id]);
        $this->assertSame(0, ChatMessage::where('chat_session_id', $sessionTime->id)->count());
        $this->assertDatabaseHas('chat_sessions', ['id' => $sessionUas->id]);
    }
}
