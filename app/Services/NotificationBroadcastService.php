<?php

namespace App\Services;

use App\Models\NotificationBroadcast;
use App\Models\User;
use App\Notifications\BroadcastSent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class NotificationBroadcastService
{
    public function dispatch(array $data, User $author): NotificationBroadcast
    {
        return DB::transaction(function () use ($data, $author) {
            $broadcast = NotificationBroadcast::create([
                'title' => $data['title'],
                'body' => $data['body'],
                'audience' => $data['audience'],
                'created_by' => $author->id,
            ]);

            

            $recipients = $this->resolveRecipients($broadcast->audience);
            if ($recipients->isNotEmpty()) {
            

                Notification::send($recipients, new BroadcastSent($broadcast));
            }

            return $broadcast;
        });
    }

    protected function resolveRecipients(string $audience)
    {
        $query = User::query();

        if ($audience === NotificationBroadcast::AUDIENCE_STUDENTS) {
            $query->where('role', User::ROLE_STUDENT);
        } elseif ($audience === NotificationBroadcast::AUDIENCE_TEACHERS) {
            $query->where('role', User::ROLE_TEACHER);
        } else {
            $query->whereIn('role', [User::ROLE_STUDENT, User::ROLE_TEACHER]);
        }

        return $query->get();
    }
}
