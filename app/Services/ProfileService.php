<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function update(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data): User {
            $newPhotoPath = $this->storeProfilePhoto($data['profile_photo'] ?? null);
            $oldPhotoPath = $user->profile_photo_path;

            if (! empty($data['remove_profile_photo']) && $oldPhotoPath) {
                Storage::disk('public')->delete($oldPhotoPath);
                $data['profile_photo_path'] = null;
            }

            if ($newPhotoPath) {
                $data['profile_photo_path'] = $newPhotoPath;
            }

            unset($data['profile_photo'], $data['remove_profile_photo']);

            $user->fill($data);

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            if ($newPhotoPath && $oldPhotoPath && $oldPhotoPath !== $newPhotoPath) {
                Storage::disk('public')->delete($oldPhotoPath);
            }

            return $user->refresh();
        });
    }

    protected function storeProfilePhoto(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store('profile-photos', 'public');
    }
}
