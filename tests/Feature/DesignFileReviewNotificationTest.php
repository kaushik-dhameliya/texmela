<?php

namespace Tests\Feature;

use App\Mail\DesignFileReviewMail;
use App\Models\Category;
use App\Models\Design;
use App\Models\DesignFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DesignFileReviewNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_file_review_status_change_emails_vendor(): void
    {
        Mail::fake();
        $vendor = User::factory()->create(['email' => 'file-review@example.test']);
        $category = Category::create(['name' => 'Mail Files', 'slug' => 'mail-files', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Mail Design', 'slug' => 'mail-design', 'description' => 'Demo', 'cover_image' => 'cover.jpg', 'price' => 50, 'status' => 'pending_review']);
        $file = DesignFile::create(['design_id' => $design->id, 'format' => 'DST', 'original_name' => 'mail.dst', 'file_path' => 'mail.dst', 'is_active' => true, 'review_status' => 'pending']);

        $file->update(['review_status' => 'approved']);

        Mail::assertSent(DesignFileReviewMail::class, fn ($mail) => $mail->decision === 'approved' && $mail->file->id === $file->id);
    }
}
