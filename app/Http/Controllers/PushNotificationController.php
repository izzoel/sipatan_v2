<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;


class PushNotificationController extends Controller
{
    public function sendNotificationToUser($userId, $title, $message)
    {
        $user = User::find($userId);
        if ($user && $user->fcm_id) {
            $token = $user->fcm_id;

            $messaging = app('firebase.messaging');
            $notification = FirebaseNotification::create($title, $message);

            $cloudMessage = CloudMessage::withTarget('token', $token)
                ->withNotification($notification);

                try {
                    $messaging->send($cloudMessage);
                    Log::info("Notification sent to user ID {$userId}");
                } catch (\Exception $e) {
                    Log::error('Failed to send notification', ['error' => $e->getMessage()]);
                }
        } else {
            Log::warning("User with ID {$userId} does not have a valid FCM token.");
        }
    }

    // Send notification to all admins
    public function sendNotificationToAdmins($title, $message)
    {
        $admins = User::where('roles', 'admin')->whereNotNull('fcm_id')->get();

        foreach ($admins as $admin) {
            $this->sendNotificationToUser($admin->id, $title, $message);
        }
    }

    public function sendNotificationToUsers($title, $message)
    {
        $users = User::where('roles', 'user')->whereNotNull('fcm_id')->get();
        $messaging = app('firebase.messaging');

        foreach ($users as $user) {
            if ($user->fcm_id) {
                $token = $user->fcm_id;

                $cloudMessage = CloudMessage::withTarget('token', $token)
                ->withNotification([
                    'title' => $title,
                    'body' => $message,
                ]);

                try {
                    $messaging->send($cloudMessage);
                } catch (\Exception $e) {
                    Log::error('Failed to send notification to user', [
                        'user_id' => $user->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }
    }

    public function sendNotificationToTeam($teamLeaderId, $teamMembers, $title, $message)
    {
        // Kirim notifikasi ke leader
        $this->sendNotificationToUser($teamLeaderId, $title, $message);

        // Kirim notifikasi ke setiap member
        foreach ($teamMembers as $memberId) {
            $this->sendNotificationToUser($memberId, $title, $message);
        }
    }

    public function sendNotificationToReporter($reporterId, $title, $message)
    {
        $this->sendNotificationToUser($reporterId, $title, $message);
    }

    public function sendNotificationToSubdistrictUsers(array $subdistrictIds, $title, $message)
    {
        // Dapatkan semua pengguna yang berada di subdistrict yang dipilih
        $users = User::whereIn('subdistrict_id', $subdistrictIds)->whereNotNull('fcm_id')->get();

        foreach ($users as $user) {
            $this->sendNotificationToUser($user->id, $title, $message);
        }
    }


}
