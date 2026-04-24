<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Selamat Datang');
    }

    public function test_student_can_register_borrow_and_return_a_book(): void
    {
        $book = \App\Models\Book::create([
            'title' => 'Dasar Basis Data',
            'author' => 'Admin Sekolah',
            'stock' => 2,
        ]);

        $registerResponse = $this->post(route('register.store'), [
            'name' => 'Budi',
            'username' => 'budi',
            'email' => 'budi@example.com',
            'student_number' => 'NIS-101',
            'class_name' => 'XI RPL 2',
            'phone' => '08123',
            'address' => 'Jl. Sekolah',
            'profile_photo' => UploadedFile::fake()->image('budi.png'),
            'password' => 'secret12',
            'password_confirmation' => 'secret12',
        ]);

        $registerResponse->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();

        $student = User::query()->where('username', 'budi')->firstOrFail();
        $this->assertNotNull($student->profile_photo_path);
        $this->assertStringStartsWith('profile-photos/', $student->profile_photo_path);

        $borrowResponse = $this->post(route('student.borrowings.store'), [
            'book_id' => $book->id,
            'due_date' => now()->addDays(14)->toDateString(),
            'notes' => 'Dipinjam untuk tugas.',
        ]);

        $borrowResponse->assertRedirect(route('student.dashboard'));
        $this->assertDatabaseHas('borrowings', [
            'book_id' => $book->id,
            'status' => 'dipinjam',
        ]);

        $createdBorrowing = Borrowing::query()->latest('id')->first();
        $this->assertSame(now()->addDays(14)->toDateString(), $createdBorrowing->due_date->toDateString());

        $borrowingId = $createdBorrowing->id;

        $returnResponse = $this->patch(route('student.borrowings.return', $borrowingId), [
            'return_notes' => 'Sudah selesai dibaca.',
        ]);

        $returnResponse->assertRedirect(route('student.dashboard'));
        $this->assertDatabaseHas('borrowings', [
            'id' => $borrowingId,
            'status' => 'dikembalikan',
        ]);

        if ($student->profile_photo_path) {
            File::delete(public_path($student->profile_photo_path));
        }
    }

    public function test_admin_dashboard_requires_admin_role(): void
    {
        $student = User::create([
            'name' => 'Siswa Biasa',
            'username' => 'siswa-biasa',
            'class_name' => 'X TKJ 1',
            'role' => 'siswa',
            'password' => 'password',
        ]);

        $this->actingAs($student);

        $response = $this->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_returning_a_late_book_creates_a_fine(): void
    {
        $student = User::create([
            'name' => 'Siswa Telat',
            'username' => 'siswa-telat',
            'class_name' => 'XI RPL 3',
            'role' => 'siswa',
            'password' => 'password',
        ]);

        $book = Book::create([
            'title' => 'Algoritma Lanjut',
            'author' => 'Guru Produktif',
            'stock' => 1,
        ]);

        $borrowing = Borrowing::create([
            'code' => 'TRX-TEST-LATE',
            'user_id' => $student->id,
            'book_id' => $book->id,
            'borrowed_at' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(3)->toDateString(),
            'status' => 'dipinjam',
        ]);

        $this->actingAs($student);

        $response = $this->patch(route('student.borrowings.return', $borrowing), [
            'return_notes' => 'Telat mengembalikan.',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertDatabaseHas('fines', [
            'borrowing_id' => $borrowing->id,
            'user_id' => $student->id,
            'days_late' => 3,
            'total_amount' => 15000,
            'is_paid' => false,
        ]);
    }

    public function test_overdue_borrowing_creates_visible_fine_before_book_is_returned(): void
    {
        $student = User::create([
            'name' => 'Siswa Overdue',
            'username' => 'siswa-overdue',
            'class_name' => 'XI RPL 5',
            'role' => 'siswa',
            'password' => 'password',
        ]);

        $book = Book::create([
            'title' => 'Analisis Sistem',
            'author' => 'Guru SI',
            'stock' => 1,
        ]);

        $borrowing = Borrowing::create([
            'code' => 'TRX-TEST-OVERDUE',
            'user_id' => $student->id,
            'book_id' => $book->id,
            'borrowed_at' => now()->subDays(8)->toDateString(),
            'due_date' => now()->subDays(2)->toDateString(),
            'status' => 'dipinjam',
        ]);

        $this->actingAs($student);

        $response = $this->get(route('student.dashboard'));

        $response->assertOk();
        $this->assertDatabaseHas('fines', [
            'borrowing_id' => $borrowing->id,
            'user_id' => $student->id,
            'days_late' => 2,
            'total_amount' => 10000,
            'is_paid' => false,
        ]);
    }

    public function test_student_can_open_book_detail_page_and_see_description(): void
    {
        $student = User::create([
            'name' => 'Pembaca Detail',
            'username' => 'pembaca-detail',
            'class_name' => 'XI RPL 6',
            'role' => 'siswa',
            'password' => 'password',
        ]);

        $book = Book::create([
            'title' => 'Terus Lah Bodoh Jangan Pintar',
            'author' => 'Tere Liye',
            'category' => 'Novel',
            'stock' => 2,
            'description' => 'Novel yang bisa dibuka dari dashboard siswa untuk melihat detail lengkap buku.',
        ]);

        $this->actingAs($student);

        $response = $this->get(route('student.books.show', $book));

        $response->assertOk();
        $response->assertSee($book->title);
        $response->assertSee($book->description);
    }

    public function test_admin_can_mark_fine_as_paid_without_manual_payment_method_input(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin-test',
            'role' => 'admin',
            'password' => 'password',
        ]);

        $student = User::create([
            'name' => 'Siswa Denda',
            'username' => 'siswa-denda',
            'class_name' => 'X TKJ 2',
            'role' => 'siswa',
            'password' => 'password',
        ]);

        $book = Book::create([
            'title' => 'Jaringan Komputer',
            'author' => 'Tim Lab',
            'stock' => 1,
        ]);

        $borrowing = Borrowing::create([
            'code' => 'TRX-TEST-FINE',
            'user_id' => $student->id,
            'book_id' => $book->id,
            'borrowed_at' => now()->subDays(9)->toDateString(),
            'due_date' => now()->subDays(4)->toDateString(),
            'returned_at' => now()->toDateString(),
            'status' => 'dikembalikan',
        ]);

        $fine = Fine::createOrUpdateFine($borrowing->fresh());

        $this->actingAs($admin);

        $response = $this->patch(route('admin.fines.mark-as-paid', $fine));

        $response->assertRedirect(route('admin.fines.index'));
        $this->assertDatabaseHas('fines', [
            'id' => $fine->id,
            'is_paid' => true,
            'payment_method' => 'cash',
        ]);
    }

    public function test_admin_cannot_mark_fine_as_paid_while_book_is_still_borrowed(): void
    {
        $admin = User::create([
            'name' => 'Admin Fine',
            'username' => 'admin-fine',
            'role' => 'admin',
            'password' => 'password',
        ]);

        $student = User::create([
            'name' => 'Siswa Fine Aktif',
            'username' => 'siswa-fine-aktif',
            'class_name' => 'X TKJ 3',
            'role' => 'siswa',
            'password' => 'password',
        ]);

        $book = Book::create([
            'title' => 'Manajemen Proyek',
            'author' => 'Guru Produktif',
            'stock' => 1,
        ]);

        $borrowing = Borrowing::create([
            'code' => 'TRX-TEST-FINE-ACTIVE',
            'user_id' => $student->id,
            'book_id' => $book->id,
            'borrowed_at' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(2)->toDateString(),
            'status' => 'dipinjam',
        ]);

        $fine = Fine::createOrUpdateFine($borrowing->fresh());

        $this->actingAs($admin);

        $response = $this->patch(route('admin.fines.mark-as-paid', $fine));

        $response->assertRedirect(route('admin.fines.index'));
        $this->assertDatabaseHas('fines', [
            'id' => $fine->id,
            'is_paid' => false,
        ]);
    }

    public function test_admin_can_create_book_with_cover_image(): void
    {
        $admin = User::create([
            'name' => 'Admin Buku',
            'username' => 'admin-buku',
            'role' => 'admin',
            'password' => 'password',
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('admin.books.store'), [
            'title' => 'Pemrograman Laravel',
            'author' => 'Guru Web',
            'category' => 'Web',
            'shelf_code' => 'WEB-1',
            'stock' => 3,
            'cover_image' => UploadedFile::fake()->image('laravel-book.jpg'),
        ]);

        $response->assertRedirect(route('admin.books.index'));

        $book = Book::query()->where('title', 'Pemrograman Laravel')->firstOrFail();
        $this->assertNotNull($book->cover_image_path);
        $this->assertStringStartsWith('book-covers/', $book->cover_image_path);

        if ($book->cover_image_path) {
            File::delete(public_path($book->cover_image_path));
        }
    }

    public function test_student_can_update_profile_photo_from_dashboard(): void
    {
        $student = User::create([
            'name' => 'Foto Siswa',
            'username' => 'foto-siswa',
            'class_name' => 'XI RPL 4',
            'role' => 'siswa',
            'password' => 'password',
        ]);

        $this->actingAs($student);

        $response = $this->patch(route('student.profile-photo.update'), [
            'profile_photo' => UploadedFile::fake()->image('profil-baru.jpg'),
        ]);

        $response->assertRedirect(route('student.profile.show'));

        $student->refresh();
        $this->assertNotNull($student->profile_photo_path);
        $this->assertStringStartsWith('profile-photos/', $student->profile_photo_path);

        if ($student->profile_photo_path) {
            File::delete(public_path($student->profile_photo_path));
        }
    }
}
