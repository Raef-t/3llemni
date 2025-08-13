<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
         if ($user->isDirty('avatar')) {
            $oldPath = $user->getOriginal('avatar');
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        if ($user->isDirty('identity_file')) {
            $oldPath = $user->getOriginal('identity_file');
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
   
    }


    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
        Storage::disk('public')->delete($user->avatar);
    }

    if ($user->identity_file && Storage::disk('public')->exists($user->identity_file)) {
        Storage::disk('public')->delete($user->identity_file);
    }
    }
}
