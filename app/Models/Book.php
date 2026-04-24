<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'publish_year',
        'category',
        'shelf_code',
        'cover_image_path',
        'stock',
        'description',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class)->where('status', 'dipinjam');
    }

    public function getAvailableStockAttribute(): int
    {
        $active = $this->active_borrowings_count ?? $this->activeBorrowings()->count();

        return max($this->stock - $active, 0);
    }

    public function getCoverImageUrlAttribute(): ?string
    {
        return $this->cover_image_path ? asset($this->cover_image_path) : null;
    }

    public function storeCoverImage(UploadedFile $cover): void
    {
        $directory = public_path('book-covers');
        File::ensureDirectoryExists($directory);

        $extension = $cover->getClientOriginalExtension() ?: $cover->extension() ?: 'jpg';
        $filename = Str::uuid().'.'.$extension;
        $cover->move($directory, $filename);

        $oldPath = $this->cover_image_path;

        $this->forceFill([
            'cover_image_path' => 'book-covers/'.$filename,
        ])->save();

        if ($oldPath && File::exists(public_path($oldPath))) {
            File::delete(public_path($oldPath));
        }
    }

    public function deleteCoverImage(): void
    {
        if ($this->cover_image_path && File::exists(public_path($this->cover_image_path))) {
            File::delete(public_path($this->cover_image_path));
        }
    }
}
